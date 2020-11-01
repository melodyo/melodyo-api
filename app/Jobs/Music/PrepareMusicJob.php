<?php

namespace App\Jobs\Music;

use Storage;
use App\Models\Music;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PrepareMusicJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var Music
     */
    private $music;

    /**
     * Create a new job instance.
     *
     * @param Music $music
     */
    public function __construct(Music $music)
    {
        $this->music = $music;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \League\Flysystem\FileNotFoundException
     */
    public function handle()
    {
        if (!Storage::disk('public')->exists($this->music->path)) return;
        $size = Storage::disk('public')->getSize($this->music->path);
        $this->music->update(['size' => $size]);
    }
}
