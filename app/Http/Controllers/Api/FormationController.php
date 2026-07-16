<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FormationResource;
use App\Http\Resources\PublicationResource;
use App\Http\Resources\VideoResource;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormationController extends Controller
{
    /**
     * Identité visuelle unifiée (charte du prospectus REHOBOTH) : les couleurs ne
     * sont pas éditables par l'admin — le front les impose de toute façon.
     */
    private const CHARTER = [
        'color'        => '#1e3a8a',
        'color_dark'   => '#14275f',
        'gradient'     => 'linear-gradient(135deg, #0a1533, #14275f, #1e3a8a)',
        'badge_accent' => '#d4af37',
    ];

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

    // -----------------------------------------------------------------------
    // CRUD admin (protégé par auth:sanctum)
    // -----------------------------------------------------------------------

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $id = $this->uniqueId($data['id'] ?? Str::slug($data['theme']));

        $formation = Formation::create([
            'id'          => $id,
            'day'         => $data['day'],
            'day_short'   => $data['day_short'],
            'time'        => $data['time'],
            'theme'       => $data['theme'],
            'title'       => $data['title'],
            'subtitle'    => $data['subtitle'] ?? '',
            'description' => $data['description'] ?? null,
            'sort_order'  => $data['sort_order'] ?? ((int) Formation::max('sort_order') + 1),
            ...self::CHARTER,
        ]);

        $this->syncLevels($formation, $data['levels'] ?? []);

        return new FormationResource($formation->load('levels'));
    }

    public function update(Request $request, string $id)
    {
        $formation = Formation::findOrFail($id);
        $data = $this->validateData($request);

        $formation->update([
            'day'         => $data['day'],
            'day_short'   => $data['day_short'],
            'time'        => $data['time'],
            'theme'       => $data['theme'],
            'title'       => $data['title'],
            'subtitle'    => $data['subtitle'] ?? '',
            'description' => $data['description'] ?? null,
            'sort_order'  => $data['sort_order'] ?? $formation->sort_order,
        ]);

        if (array_key_exists('levels', $data)) {
            $this->syncLevels($formation, $data['levels']);
        }

        return new FormationResource($formation->load('levels'));
    }

    public function destroy(string $id)
    {
        $formation = Formation::findOrFail($id);
        // La FK cascade supprime aussi niveaux, vidéos, publications et inscriptions.
        $formation->delete();

        return response()->json(['ok' => true]);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'id'            => ['sometimes', 'string', 'max:60', 'regex:/^[a-z0-9-]+$/'],
            'day'           => ['required', 'string', 'max:40'],
            'day_short'     => ['required', 'string', 'max:8'],
            'time'          => ['required', 'string', 'max:40'],
            'theme'         => ['required', 'string', 'max:120'],
            'title'         => ['required', 'string', 'max:200'],
            'subtitle'      => ['nullable', 'string', 'max:200'],
            'description'   => ['nullable', 'string', 'max:1000'],
            'sort_order'    => ['nullable', 'integer'],
            'levels'        => ['sometimes', 'array'],
            'levels.*.code' => ['required', 'string', 'max:10'],
            'levels.*.label' => ['required', 'string', 'max:200'],
        ]);
    }

    /** Garantit un identifiant (slug) unique en base. */
    private function uniqueId(string $base): string
    {
        $base = Str::slug($base) ?: 'formation';
        $id = $base;
        $n = 2;
        while (Formation::whereKey($id)->exists()) {
            $id = $base.'-'.$n++;
        }

        return $id;
    }

    /** Remplace l'ensemble des niveaux de la formation par ceux fournis. */
    private function syncLevels(Formation $formation, array $levels): void
    {
        $formation->levels()->delete();
        foreach (array_values($levels) as $i => $level) {
            $formation->levels()->create([
                'code'       => $level['code'],
                'label'      => $level['label'],
                'sort_order' => $i,
            ]);
        }
    }
}
