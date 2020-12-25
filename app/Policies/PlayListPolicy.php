<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PlayList;

class PlayListPolicy
{
    /**
     * Determine if the given playList can be show by the user.
     *
     * @param User $user
     * @param PlayList $playList
     * @return bool
     */
    public function show(User $user, PlayList $playList)
    {
        return $user->id === $playList->user_id || $playList->shareable;
    }

    /**
     * Determine if the given playList can be updated by the user.
     *
     * @param User $user
     * @param PlayList $playList
     * @return bool
     */
    public function update(User $user, PlayList $playList)
    {
        return $user->id === $playList->user_id;
    }

    /**
     * Determine if the given playList can be deleted by the user.
     *
     * @param User $user
     * @param PlayList $playList
     * @return bool
     */
    public function delete(User $user, PlayList $playList)
    {
        return $user->id === $playList->user_id;
    }
}
