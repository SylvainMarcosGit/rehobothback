<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VideoResource;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $query = Video::query()->latest('id');

        if ($request->filled('formation_id')) {
            $query->where('formation_id', $request->input('formation_id'));
        }

        if ($request->filled('per_page')) {
            return VideoResource::collection($query->paginate((int) $request->input('per_page')));
        }

        return VideoResource::collection($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'formation_id' => ['required', 'exists:formations,id'],
            'title'        => ['required', 'string', 'max:255'],
            'duration'     => ['required', 'string', 'max:50'],
            'url'          => ['nullable', 'string', 'max:1000'],
            'views'        => ['nullable', 'integer', 'min:0'],
            'date'         => ['required', 'string', 'max:50'],
        ]);

        $data['url'] = $data['url'] ?? '#';
        $data['views'] = $data['views'] ?? 0;

        $video = Video::create($data);

        return new VideoResource($video);
    }

    public function update(Request $request, Video $video)
    {
        $data = $request->validate([
            'formation_id' => ['sometimes', 'exists:formations,id'],
            'title'        => ['sometimes', 'string', 'max:255'],
            'duration'     => ['sometimes', 'string', 'max:50'],
            'url'          => ['nullable', 'string', 'max:1000'],
            'views'        => ['sometimes', 'integer', 'min:0'],
            'date'         => ['sometimes', 'string', 'max:50'],
        ]);

        $video->update($data);

        return new VideoResource($video);
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return response()->json(['deleted' => true]);
    }

    /**
     * Incrémente le compteur de vues (endpoint public, appelé au lancement
     * de la lecture côté participant).
     */
    public function view(Video $video)
    {
        $video->increment('views');

        return new VideoResource($video->fresh());
    }
}
