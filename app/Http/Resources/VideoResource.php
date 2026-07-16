<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VideoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => (string) $this->id,
            'formationId' => $this->formation_id,
            'title'       => $this->title,
            'duration'    => $this->duration,
            'url'         => $this->url,
            'views'       => $this->views,
            'date'        => $this->date,
        ];
    }
}
