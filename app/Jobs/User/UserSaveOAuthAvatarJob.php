<?php

namespace App\Jobs\User;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\UploadedFile;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UserSaveOAuthAvatarJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    /**
     * @var User
     */
    private $user;
    /**
     * @var string
     */
    private $avatar;

    /**
     * Create a new job instance.
     *
     * @param User $user
     * @param string $avatar
     */
    public function __construct(User $user, string $avatar)
    {
        $this->user = $user;
        $this->avatar = $avatar;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \QCod\ImageUp\Exceptions\InvalidUploadFieldException
     */
    public function handle()
    {
        if ($this->avatar) {
            $info = pathinfo($this->avatar);
            $contents = file_get_contents($this->avatar);
            $file = storage_path($info['basename']);
            file_put_contents($file, $contents);
            $uploaded_file = new UploadedFile($file, $info['basename']);
            $this->user->uploadFile($uploaded_file, 'avatar');
            unlink($file);
        }
    }
}
