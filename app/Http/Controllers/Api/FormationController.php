<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FormationResource;
use App\Http\Resources\PublicationResource;
use App\Http\Resources\VideoResource;
use App\Models\Formation;

class FormationController extends Controller
{
    public function index()
    {
        $formations = Formation::with('levels')->orderBy('sort_order')->get();

        return FormationResource::collection($formations);
    }

    public function show(string $id)
    {
        $formation = Formation::with('levels')->findOrFail($id);

        return new FormationResource($formation);
    }

    public function videos(string $id)
    {
        $formation = Formation::findOrFail($id);

        return VideoResource::collection($formation->videos);
    }

    public function publications(string $id)
    {
        $formation = Formation::findOrFail($id);

        return PublicationResource::collection($formation->publications);
    }
}
