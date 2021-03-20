<?php

namespace App\Http\Resources\Admin\Music;

use App\Models\Music;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class MusicShowResource
 * @package App\Http\Resources\Admin\Music
 *
 * @mixin Music
 */
class MusicShowResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            "id"       => $this->id,
            'title'    => $this->title,
            'number'   => $this->number,
            'duration' => $this->duration,
            'size'     => $this->size,
        ];
    }
}
