<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => (string) $this->id,
            'formationId' => $this->formation_id,
            'title'       => $this->title,
            'content'     => $this->content,
            'author'      => $this->author,
            'date'        => $this->date,
            'type'        => $this->type,
            'likes'       => $this->likes,
        ];
    }
}
