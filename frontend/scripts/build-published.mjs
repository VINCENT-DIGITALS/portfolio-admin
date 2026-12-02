import { createHash } from 'node:crypto';
import { mkdir, readFile, rm, writeFile } from 'node:fs/promises';
import path from 'node:path';

const root = process.cwd();
const generatedFile = path.join(root, 'src/generated/published.generated.json');
const mediaDir = path.join(root, 'public/published-media');
const token = process.env.PUBLISH_EXPORT_TOKEN;
const apiUrl = (process.env.NEXT_PUBLIC_API_URL || '').replace(/\/$/, '');

await mkdir(path.dirname(generatedFile), { recursive: true });
const useLiveExport = Boolean(token && apiUrl && !apiUrl.includes('localhost'));
if (!useLiveExport && !process.env.VERCEL) {
  await writeFile(generatedFile, 'null\n');
  console.log('Published snapshot disabled; using the live API.');
  process.exit(0);
}

async function get(url, headers = {}) {
  const response = await fetch(url, { headers, signal: AbortSignal.timeout(120000) });
  if (!response.ok) throw new Error(`${url}: HTTP ${response.status}`);
  return response;
}

let exported;
if (useLiveExport) {
  const exportResponse = await get(`${apiUrl}/api/publish/export`, { Authorization: `Bearer ${token}` });
  exported = (await exportResponse.json()).data;
} else {
  const baked = JSON.parse(await readFile(path.join(root, 'src/lib/snapshot.generated.json'), 'utf8')).data;
  const projects = (baked['/api/projects']?.data ?? []).map((project) =>
    baked[`/api/projects/${project.slug}`]?.data ?? project);
  const blogs = (baked['/api/blogs']?.data ?? []).map((blog) =>
    baked[`/api/blogs/${blog.slug}`]?.data ?? blog);
  exported = {
    public_settings: baked['/api/public-settings']?.data,
    profile: baked['/api/profile']?.data ?? null,
    skills: baked['/api/skills']?.data ?? [],
    projects,
    blogs,
    experiences: baked['/api/experiences']?.data ?? [],
    education: baked['/api/education']?.data ?? [],
    certificates: baked['/api/certificates']?.data ?? [],
    comments: [
      ...(baked['/api/comments?general_only=1']?.data ?? []),
      ...projects.flatMap((project) => baked[`/api/comments?project_id=${project.id}`]?.data ?? []),
    ],
  };
  console.log('Using the checked-in content snapshot for this first static build.');
}
if (!exported || !Array.isArray(exported.projects) || !Array.isArray(exported.blogs)) {
  throw new Error('Invalid publish export response.');
}

const sourceUrls = new Set();
const imageKeys = new Set(['profile_image_url', 'app_icon_url', 'featured_image_url', 'cover_image_url', 'image_url', 'icon_url']);
function collect(value) {
  if (!value || typeof value !== 'object') return;
  if (Array.isArray(value)) return value.forEach(collect);
  for (const [key, item] of Object.entries(value)) {
    if (imageKeys.has(key) && typeof item === 'string' && item) sourceUrls.add(item);
    else collect(item);
  }
}
collect(exported);

const extensions = new Map([
  ['image/jpeg', 'jpg'], ['image/png', 'png'], ['image/webp', 'webp'],
  ['image/gif', 'gif'], ['image/avif', 'avif'], ['image/svg+xml', 'svg'],
]);
const replacements = new Map();
await rm(mediaDir, { recursive: true, force: true });
await mkdir(mediaDir, { recursive: true });

for (const source of sourceUrls) {
  const parsed = new URL(source);
  if (parsed.protocol !== 'https:') throw new Error(`Image must use HTTPS: ${source}`);

  const isSupabase = parsed.hostname.endsWith('.supabase.co');
  if (!isSupabase && parsed.hostname !== 'images.unsplash.com') {
    throw new Error(`Image host is not allowed for publishing: ${parsed.hostname}`);
  }

  const response = isSupabase && useLiveExport
    ? await get(`${apiUrl}/api/publish/media?url=${encodeURIComponent(source)}`, { Authorization: `Bearer ${token}` })
    : await get(source);
  if (!isSupabase && new URL(response.url).hostname !== 'images.unsplash.com') {
    throw new Error(`Image redirected outside the allowed host: ${source}`);
  }
  const type = response.headers.get('content-type')?.split(';')[0]?.trim().toLowerCase();
  const extension = extensions.get(type);
  if (!extension) throw new Error(`Unsupported image type for ${source}: ${type || 'none'}`);
  const bytes = Buffer.from(await response.arrayBuffer());
  if (bytes.length === 0 || bytes.length > 20 * 1024 * 1024) {
    throw new Error(`Image is empty or over 20 MB: ${source}`);
  }
  const name = `${createHash('sha256').update(bytes).digest('hex')}.${extension}`;
  await writeFile(path.join(mediaDir, name), bytes);
  replacements.set(source, `/published-media/${name}`);
}

function replaceImages(value) {
  if (Array.isArray(value)) return value.map(replaceImages);
  if (!value || typeof value !== 'object') return value;
  return Object.fromEntries(Object.entries(value).map(([key, item]) => [
    key,
    imageKeys.has(key) && typeof item === 'string' ? (replacements.get(item) || item) : replaceImages(item),
  ]));
}

const snapshot = { published_at: new Date().toISOString(), data: replaceImages(exported) };
await writeFile(generatedFile, `${JSON.stringify(snapshot)}\n`);
console.log(`Prepared published snapshot with ${sourceUrls.size} images.`);
