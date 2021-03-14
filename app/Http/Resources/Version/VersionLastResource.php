<?php

namespace App\Http\Resources\Version;

use App\Models\Version;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * Class VersionLastResource
 * @package App\Http\Resources\Version
 *
 * @mixin Version
 */
class VersionLastResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'urls' => [
                'apk' => Storage::disk('versions')->url("melodyo-{$this->name}.apk")
            ]
        ];
    }
}
