import 'server-only';
import { toApiUrl } from './api';
import { hasPublishedSnapshot, publishedResponse } from './published';
import { getSnapshot } from './snapshot';

/** Read the immutable published snapshot when available, otherwise the live API in local development. */
export async function ssrFetch<T>(path: string, revalidate = 60): Promise<T | null> {
  if (hasPublishedSnapshot) return publishedResponse(path) as T | null;
  try {
    const res = await fetch(toApiUrl(path), { next: { revalidate }, headers: { Accept: 'application/json' } });
    if (!res.ok) return getSnapshot<T>(path);
    return (await res.json()) as T;
  } catch {
    return getSnapshot<T>(path);
  }
}
