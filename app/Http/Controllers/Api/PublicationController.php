<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicationResource;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Publication::query()->latest('id');

        if ($request->filled('formation_id')) {
            $query->where('formation_id', $request->input('formation_id'));
        }

        if ($request->filled('per_page')) {
            return PublicationResource::collection($query->paginate((int) $request->input('per_page')));
        }

        return PublicationResource::collection($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'formation_id' => ['required', 'exists:formations,id'],
            'title'        => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string'],
            'author'       => ['nullable', 'string', 'max:255'],
            'type'         => ['required', Rule::in(['article', 'annonce', 'prière'])],
            'date'         => ['required', 'string', 'max:50'],
        ]);

        $data['author'] = $data['author'] ?? 'Rehoboth';

        $publication = Publication::create($data);

        return new PublicationResource($publication);
    }

    public function update(Request $request, Publication $publication)
    {
        $data = $request->validate([
            'title'   => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
            'author'  => ['sometimes', 'string', 'max:255'],
            'type'    => ['sometimes', Rule::in(['article', 'annonce', 'prière'])],
            'date'    => ['sometimes', 'string', 'max:50'],
            'likes'   => ['sometimes', 'integer', 'min:0'],
        ]);

        $publication->update($data);

        return new PublicationResource($publication);
    }

    public function destroy(Publication $publication)
    {
        $publication->delete();

        return response()->json(['deleted' => true]);
    }

    public function like(Publication $publication)
    {
        $publication->increment('likes');

        return new PublicationResource($publication->fresh());
    }
}
