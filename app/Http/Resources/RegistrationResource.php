<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class RegistrationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => (string) $this->id,
            'nom'             => $this->nom,
            'prenom'          => $this->prenom,
            'email'           => $this->email,
            'telephone'       => $this->telephone,
            'formationId'     => $this->formation_id,
            'formationIds'    => $this->formation_ids ?? [$this->formation_id],
            'eglise'          => $this->eglise,
            'date'            => $this->date,
            'badgeDownloaded' => $this->badge_downloaded,
            'photo'           => $this->photoUrl($request),
        ];
    }

    /**
     * Anciennes lignes : data URL base64 renvoyée telle quelle.
     * Nouvelles lignes : chemin fichier → URL absolue sur l'hôte courant
     * (robuste quel que soit le port de `php artisan serve`).
     */
    private function photoUrl(Request $request): ?string
    {
        if (! $this->photo) {
            return null;
        }

        if (Str::startsWith($this->photo, 'data:')) {
            return $this->photo;
        }

        return $request->getSchemeAndHttpHost().'/storage/'.ltrim($this->photo, '/');
    }
}
