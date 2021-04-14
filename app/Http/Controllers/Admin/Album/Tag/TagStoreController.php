<?php

namespace App\Http\Controllers\Admin\Album\Tag;

use App\Models\Tag;
use App\Models\Album;
use App\Scopes\ActiveScope;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Album\Tag\TagStoreRequest;

class TagStoreController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param Album $album
     * @return \Illuminate\Http\JsonResponse
     */
    public function __invoke(TagStoreRequest $request, Album $album)
    {
        $tagIds = [];

        if ($request->mood)
            $tagIds = array_merge($tagIds, $this->findOrCreateTags($request->mood, 1));
        if ($request->genre)
            $tagIds = array_merge($tagIds, $this->findOrCreateTags($request->genre, 2));
        if ($request->instrumentals)
            $tagIds = array_merge($tagIds, $this->findOrCreateTags($request->instrumentals, 3));

        $album->tags()->sync(array_unique($tagIds));

        return response()->json(['message' => '', 'data' => $tagIds]);
    }

    /**
     * @param array $items
     * @param int $categoryId
     * @return array
     */
    public function findOrCreateTags(array $items, int $categoryId): array
    {
        $tagIds = [];
        foreach ($items as $item) {
            if (!$item) continue;
            $name = Str::of($item)->title()->replace('-', ' ');
            $tag = Tag::query()
                ->withoutGlobalScope(ActiveScope::class)
                ->firstOrCreate(['slug' => $item, 'category_id' => $categoryId], ['name_en' => $name]);
            $tagIds[] = $tag->id;
        }
        return $tagIds;
    }
}
