<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Certificate;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Services\SupabaseStorageService;
use Illuminate\Support\Facades\Http;
use Throwable;

class PublishController extends Controller
{
    public function __invoke(SupabaseStorageService $storage)
    {
        $hook = (string) config('services.publish.deploy_hook_url');
        $token = (string) config('services.publish.export_token');
        if ($hook === '' || $token === '') {
            return response()->json(['message' => 'Publishing is not configured on the backend.'], 503);
        }

        $projects = Project::with('images')->where('is_published', true)->get();
        $urls = collect([
            Profile::first()?->profile_image_url,
            ...Skill::where('is_active', true)->pluck('icon_url')->all(),
            ...$projects->flatMap(fn ($project) => [
                $project->app_icon_url,
                $project->featured_image_url,
                ...$project->images->pluck('image_url')->all(),
            ])->all(),
            ...Blog::where('is_published', true)->pluck('cover_image_url')->all(),
            ...Certificate::pluck('image_url')->all(),
        ])->filter()->unique();

        foreach ($urls as $url) {
            try {
                $host = parse_url($url, PHP_URL_HOST);
                if (is_string($host) && str_ends_with($host, '.supabase.co')) {
                    $path = $storage->pathFromUrl($url);
                    if (!$path) throw new \RuntimeException('Outside the configured bucket.');
                    $file = $storage->download($path);
                    if (!str_starts_with($file['type'], 'image/')) throw new \RuntimeException('Not an image.');
                } elseif ($host === 'images.unsplash.com') {
                    $response = Http::withoutRedirecting()->timeout(30)->get($url);
                    if (!$response->successful() || !str_starts_with($response->header('Content-Type', ''), 'image/')) {
                        throw new \RuntimeException('Image is unavailable.');
                    }
                } else {
                    throw new \RuntimeException('Image host is not supported.');
                }
            } catch (Throwable $error) {
                return response()->json(['message' => "Publish stopped: image could not be copied: {$url}"], 422);
            }
        }

        try {
            $response = Http::timeout(20)->post($hook);
        } catch (Throwable $error) {
            return response()->json(['message' => 'Could not reach the Vercel deploy hook.'], 502);
        }
        if (!$response->successful()) {
            return response()->json(['message' => 'Vercel did not accept the publish request.'], 502);
        }

        return response()->json(['message' => 'Publish started. The current site stays live until Vercel finishes the new deployment.']);
    }
}
