import snapshot from '@/generated/published.generated.json';
import type { Blog, Certificate, Comment, Education, Experience, Profile, Project, PublicSiteSettings, Skill } from './types';

type PublishedData = {
  public_settings: PublicSiteSettings;
  profile: Profile | null;
  skills: Skill[];
  projects: Project[];
  blogs: Blog[];
  experiences: Experience[];
  education: Education[];
  certificates: Certificate[];
  comments: Comment[];
};

const published = snapshot as unknown as { published_at: string; data: PublishedData } | null;
export const hasPublishedSnapshot = Boolean(published);
export const publishedAt = published?.published_at ?? null;

export function publishedResponse(path: string): { data: unknown } | null {
  if (!published) return null;
  const url = new URL(path, 'https://portfolio.local');
  const data = published.data;
  const pathname = url.pathname;

  if (pathname === '/api/public-settings') return { data: data.public_settings };
  if (pathname === '/api/profile') return { data: data.profile };
  if (pathname === '/api/skills') return { data: data.skills };
  if (pathname === '/api/experiences') return { data: data.experiences };
  if (pathname === '/api/education') return { data: data.education };
  if (pathname === '/api/certificates') return { data: data.certificates };
  if (pathname === '/api/projects') {
    let projects = data.projects;
    if (url.searchParams.get('featured') === '1') projects = projects.filter((p) => p.is_featured);
    const category = url.searchParams.get('category');
    if (category) projects = projects.filter((p) => p.category === category);
    return { data: projects };
  }
  if (pathname.startsWith('/api/projects/')) {
    return { data: data.projects.find((p) => p.slug === decodeURIComponent(pathname.slice('/api/projects/'.length))) ?? null };
  }
  if (pathname === '/api/blogs') return { data: data.blogs };
  if (pathname.startsWith('/api/blogs/')) {
    return { data: data.blogs.find((b) => b.slug === decodeURIComponent(pathname.slice('/api/blogs/'.length))) ?? null };
  }
  if (pathname === '/api/comments') {
    const projectId = url.searchParams.get('project_id');
    if (projectId) return { data: data.comments.filter((c) => c.project_id === Number(projectId)) };
    if (url.searchParams.get('general_only') === '1') return { data: data.comments.filter((c) => c.project_id === null) };
    return { data: data.comments };
  }
  return null;
}
