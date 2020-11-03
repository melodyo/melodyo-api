<?php

namespace App\Http\Resources\Music;

use App\Models\Music;
use App\Http\Resources\Album\AlbumIndexResource;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class MusicIndexResource
 * @package App\Http\Resources\Music
 *
 * @mixin Music
 */
class MusicIndexResource extends JsonResource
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
            "id"           => $this->id,
            'title'        => $this->title,
            'track_number' => $this->track_number,
            'duration'     => $this->duration,
            'is_favorite'  => $this->checkExistsLike(),
            'sources'      => [
                [
                    'size'    => 456400,
                    'path'    => 'https://dl.songsara.net/RaMt!N/99/8-Aban/Amity%20Fall%20-%20Mysa%20%282020%29%20SONGSARA.NET.mp3',
                    'bitrate' => 64,
                    'format'  => 'mp3'
                ],
                [
                    'size'    => 456400,
                    'path'    => 'https://dl.songsara.net/RaMt!N/99/8-Aban/Amity%20Fall%20-%20Mysa%20%282020%29%20SONGSARA.NET.mp3',
                    'bitrate' => 128,
                    'format'  => 'mp3'
                ],
                [
                    'size'    => 456400,
                    'path'    => 'https://dl.songsara.net/RaMt!N/99/8-Aban/Amity%20Fall%20-%20Mysa%20%282020%29%20SONGSARA.NET.mp3',
                    'bitrate' => 320,
                    'format'  => 'mp3'
                ]
            ],
            'album'        => AlbumIndexResource::make($this->whenLoaded('album')),
        ];
    }
}
