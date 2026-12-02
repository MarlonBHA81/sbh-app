<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Announcement;
use App\Models\Post;
use App\Services\Posts\PostService;
use App\Support\ViewerReactions;
use App\Support\ViewerSatelliteState;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Live admin announcements, pinned above the feed. A linked post is only
 * included when the viewer may see it; an announcement whose linked post is
 * hidden or gone falls back to its own title/body.
 */
class AnnouncementController extends Controller
{
    private const MAX = 5;

    public function index(Request $request): JsonResponse
    {
        $viewer = $request->attributes->get('activeProfile');

        $announcements = Announcement::query()
            ->live()
            ->with(['post' => fn ($q) => $q->with(PostService::EAGER)])
            ->orderByDesc('sort_order')
            ->orderByDesc('created_at')
            ->limit(self::MAX)
            ->get();

        $posts = $announcements
            ->map(fn (Announcement $a) => $a->post)
            ->filter(fn (?Post $p) => $p !== null && $p->isPublished() && $p->isVisibleTo($viewer))
            ->values();

        if ($posts->isNotEmpty()) {
            ViewerReactions::hydrate($posts->all(), $viewer);
            ViewerSatelliteState::hydrate($posts->all(), $viewer);
        }

        $visible = $posts->keyBy('id');

        return response()->json([
            'data' => $announcements->map(fn (Announcement $a) => [
                'id' => $a->id,
                'title' => $a->title,
                'body' => $a->body,
                'link_url' => $a->link_url,
                'link_label' => $a->link_label,
                'ends_at' => $a->ends_at?->toIso8601String(),
                'post' => $a->post_id && $visible->has($a->post_id)
                    ? (new PostResource($visible->get($a->post_id)))->resolve($request)
                    : null,
            ])->values(),
        ]);
    }
}
