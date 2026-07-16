<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FormationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'day'         => $this->day,
            'dayShort'    => $this->day_short,
            'time'        => $this->time,
            'theme'       => $this->theme,
            'title'       => $this->title,
            'subtitle'    => $this->subtitle,
            'description' => $this->description,
            'color'       => $this->color,
            'colorDark'   => $this->color_dark,
            'gradient'    => $this->gradient,
            'badgeAccent' => $this->badge_accent,
            'levels'      => $this->whenLoaded('levels', fn () => $this->levels->map(fn ($l) => [
                'code'  => $l->code,
                'label' => $l->label,
            ])),
        ];
    }
}
