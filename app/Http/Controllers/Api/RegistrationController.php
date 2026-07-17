<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RegistrationResource;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    /**
     * Taille maximale acceptée pour une photo envoyée en data URL base64.
     * ~3,4 Mo de chaîne base64 ≈ 2,5 Mo d'image décodée : garde-fou contre
     * l'envoi de payloads volumineux sur cet endpoint public.
     */
    private const PHOTO_MAX_CHARS = 3_500_000;

    /**
     * Décode une photo envoyée en data URL base64 et la stocke comme fichier
     * sur le disque public, pour éviter de gonfler la table avec du base64.
     * Renvoie le chemin relatif stocké, ou la valeur telle quelle si ce n'est
     * pas une data URL (rétro-compatibilité / URL déjà fournie).
     */
    private function storePhoto(?string $photo): ?string
    {
        if (! $photo || ! Str::startsWith($photo, 'data:image/')) {
            return $photo;
        }

        [$meta, $contents] = explode(',', $photo, 2);
        $extension = Str::of($meta)->after('data:image/')->before(';')->value() ?: 'png';
        $extension = in_array($extension, ['jpeg', 'jpg', 'png', 'webp', 'gif']) ? $extension : 'png';

        $binary = base64_decode($contents, true);
        if ($binary === false) {
            return null;
        }

        $path = 'registrations/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    public function index(Request $request)
    {
        $query = Registration::query()->latest('id');

        if ($request->filled('formation_id')) {
            $formationId = (string) $request->input('formation_id');
            $query->where(function ($q) use ($formationId) {
                $q->where('formation_id', $formationId)
                    ->orWhereJsonContains('formation_ids', $formationId);
            });
        }

        if ($request->filled('per_page')) {
            return RegistrationResource::collection($query->paginate((int) $request->input('per_page')));
        }

        return RegistrationResource::collection($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'          => ['required', 'string', 'max:255'],
            'prenom'       => ['required', 'string', 'max:255'],
            'email'        => ['required', 'email', 'max:255'],
            'telephone'    => ['nullable', 'string', 'max:50'],
            'formation_id' => ['required', 'exists:formations,id'],
            'formation_ids' => ['sometimes', 'array', 'min:1'],
            'formation_ids.*' => ['distinct', 'exists:formations,id'],
            'eglise'       => ['nullable', 'string', 'max:255'],
            // Photo envoyée en multipart/form-data : validée nativement comme image.
            'photo'        => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,gif', 'max:5120'],
        ]);

        $formationIds = array_values(array_unique(array_map('strval', $data['formation_ids'] ?? [$data['formation_id']])));

        $data['date'] = now()->toDateString();
        $data['badge_downloaded'] = false;
        $data['formation_id'] = $data['formation_id'] ?? $formationIds[0];
        $data['formation_ids'] = $formationIds;
        $data['photo'] = $request->hasFile('photo')
            ? $request->file('photo')->store('registrations', 'public')
            : null;

        $registration = Registration::create($data);

        return new RegistrationResource($registration);
    }

    public function show(Registration $registration)
    {
        return new RegistrationResource($registration);
    }

    /**
     * Marque le badge d'une inscription comme généré (endpoint public,
     * appelé après le téléchargement du badge côté participant).
     */
    public function markBadge(Registration $registration)
    {
        $registration->update(['badge_downloaded' => true]);

        return new RegistrationResource($registration);
    }

    public function update(Request $request, Registration $registration)
    {
        $data = $request->validate([
            'nom'              => ['sometimes', 'string', 'max:255'],
            'prenom'           => ['sometimes', 'string', 'max:255'],
            'email'            => ['sometimes', 'email', 'max:255'],
            'telephone'        => ['nullable', 'string', 'max:50'],
            'formation_id'     => ['sometimes', 'exists:formations,id'],
            'formation_ids'    => ['sometimes', 'array', 'min:1'],
            'formation_ids.*'  => ['distinct', 'exists:formations,id'],
            'eglise'           => ['nullable', 'string', 'max:255'],
            'badge_downloaded' => ['sometimes', 'boolean'],
            'photo'            => ['nullable', 'string', 'max:'.self::PHOTO_MAX_CHARS],
        ]);

        if (array_key_exists('formation_ids', $data)) {
            $data['formation_ids'] = array_values(array_unique(array_map('strval', $data['formation_ids'])));
            $data['formation_id'] = $data['formation_id'] ?? $data['formation_ids'][0];
        }

        // Nouvelle photo en data URL : on stocke le fichier et on supprime l'ancien.
        if (array_key_exists('photo', $data) && Str::startsWith((string) $data['photo'], 'data:image/')) {
            $this->deletePhoto($registration->photo);
            $data['photo'] = $this->storePhoto($data['photo']);
        }

        $registration->update($data);

        return new RegistrationResource($registration);
    }

    public function destroy(Registration $registration)
    {
        $this->deletePhoto($registration->photo);
        $registration->delete();

        return response()->json(['deleted' => true]);
    }

    /**
     * Supprime un fichier photo stocké (ignore les anciennes valeurs base64).
     */
    private function deletePhoto(?string $photo): void
    {
        if ($photo && ! Str::startsWith($photo, 'data:') && Storage::disk('public')->exists($photo)) {
            Storage::disk('public')->delete($photo);
        }
    }
}
