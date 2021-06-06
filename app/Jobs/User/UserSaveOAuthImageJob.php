<?php

namespace App\Jobs\User;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\UploadedFile;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UserSaveOAuthImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @var User
     */
    private $user;
    /**
     * @var string
     */
    private $image;

    /**
     * Create a new job instance.
     *
     * @param User $user
     * @param string $image
     */
    public function __construct(User $user, string $image)
    {
        $this->user = $user;
        $this->image = $image;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function handle()
    {
        if (!$this->image || $this->user->hasMedia('image')) return;

        $this->user
            ->addMediaFromUrl($this->image)
            ->toMediaCollection('image');

    }
}
