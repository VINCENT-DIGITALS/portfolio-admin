<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogResource;
use App\Http\Resources\CertificateResource;
use App\Http\Resources\CommentResource;
use App\Http\Resources\EducationResource;
use App\Http\Resources\ExperienceResource;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\SkillResource;
use App\Models\Blog;
use App\Models\Certificate;
use App\Models\Comment;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;

class PublishExportController extends Controller
{
    private function authorizeExport(Request $request): void
    {
        $expected = (string) config('services.publish.export_token');
        abort_if($expected === '', 503, 'Publishing is not configured.');
        abort_unless(hash_equals($expected, (string) $request->bearerToken()), 403);
    }

    public function snapshot(Request $request)
    {
        $this->authorizeExport($request);

        $projects = Project::with('images')->where('is_published', true)
            ->orderBy('sort_order')->orderByDesc('created_at')->get();
        $blogs = Blog::where('is_published', true)
            ->orderByDesc('published_at')->orderByDesc('created_at')->get();
        $profile = Profile::first();

        $projectData = ProjectResource::collection($projects)->response()->getData(true)['data'];
        $blogData = BlogResource::collection($blogs)->response()->getData(true)['data'];
        foreach ($blogData as $index => &$blog) {
            $blog['content'] = $blogs[$index]->content;
        }
        unset($blog);

        return response()->json(['data' => [
            'public_settings' => app(PublicSettingsController::class)->index()->getData(true)['data'],
            'profile' => $profile ? (new ProfileResource($profile))->resolve($request) : null,
            'skills' => SkillResource::collection(Skill::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get())->response()->getData(true)['data'],
            'projects' => $projectData,
            'blogs' => $blogData,
            'experiences' => ExperienceResource::collection(Experience::orderBy('sort_order')->orderByDesc('start_date')->get())->response()->getData(true)['data'],
            'education' => EducationResource::collection(Education::orderBy('sort_order')->orderByDesc('start_date')->get())->response()->getData(true)['data'],
            'certificates' => CertificateResource::collection(Certificate::orderBy('sort_order')->orderByDesc('issue_date')->get())->response()->getData(true)['data'],
            'comments' => CommentResource::collection(Comment::where('status', Comment::STATUS_APPROVED)->latest()->get())->response()->getData(true)['data'],
        ]])->header('Cache-Control', 'no-store');
    }

    public function media(Request $request, SupabaseStorageService $storage)
    {
        $this->authorizeExport($request);
        $url = (string) $request->query('url', '');
        $host = parse_url($url, PHP_URL_HOST);
        abort_unless(is_string($host) && (str_ends_with($host, '.supabase.co') || $host === 'supabase.co'), 422, 'Invalid storage URL.');
        $path = $storage->pathFromUrl($url);
        abort_unless($path, 422, 'Image is outside the configured storage bucket.');

        $file = $storage->download($path);
        abort_unless(str_starts_with($file['type'], 'image/'), 422, 'Storage object is not an image.');
        return response($file['body'])->header('Content-Type', $file['type'])
            ->header('Cache-Control', 'no-store');
    }
}
