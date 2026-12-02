# Frontend — Next.js 14 + TypeScript + Tailwind

See the root `README.md` for the full setup walkthrough.

## Quickstart

```bash
cp .env.local.example .env.local
npm install
npm run dev
```

- Public site: <http://localhost:3000>
- Admin: <http://localhost:3000/admin/login>

## Folder layout

```
src/
├── app/                       # Next.js App Router pages
│   ├── page.tsx               # Landing
│   ├── about/                 # /about
│   ├── projects/[slug]/       # /projects/[slug]
│   ├── blogs/[slug]/          # /blogs/[slug]
│   ├── comments/              # /comments
│   ├── contact/               # /contact
│   ├── not-found.tsx
│   └── admin/                 # Admin CMS
│       ├── layout.tsx         # Auth gate + AdminShell
│       ├── login/             # /admin/login
│       ├── dashboard/         # /admin/dashboard
│       ├── projects/          # list + create + [id]/edit
│       ├── blogs/             # list + create + [id]/edit
│       ├── comments/
│       ├── contact-messages/
│       ├── profile/
│       ├── media/
│       └── settings/
├── components/                # Reusable components
└── lib/                       # API client, types, utils
```

## API client

`src/lib/api.ts` exposes:
- `apiClient.{get,post,put,patch,delete}` — for client-side calls (auto-handles CSRF + credentials).
- `src/lib/ssr-api.ts` provides `ssrFetch` for published snapshot reads and local live API reads.

## Deploy to Vercel

- Import `frontend/` as the project root.
- Env vars: `NEXT_PUBLIC_API_URL`, `NEXT_PUBLIC_APP_URL`, and `PUBLISH_EXPORT_TOKEN`.
- Use the same long random `PUBLISH_EXPORT_TOKEN` in the backend and Vercel. Keep it server-side; do not prefix it with `NEXT_PUBLIC_`.
- Create a Vercel Deploy Hook for the production branch, then set its URL as `PUBLISH_DEPLOY_HOOK_URL` on the backend. Set both backend variables in Render and redeploy the backend before using Publish site.
- Publish site checks every referenced image before requesting a deployment. The Vercel build calls the protected export endpoint, downloads each image (including private Supabase objects through the backend), and embeds the snapshot and images in that deployment. A missing image fails the build, preserving the previous deployment. Edits appear after the next successful Publish site deployment.
- Until the publish token and deploy hook are configured, the first Vercel build uses the checked-in content snapshot and downloads its public Supabase images. Once configured, builds use fresh backend content and authenticated Storage reads.
