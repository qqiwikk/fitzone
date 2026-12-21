<?php

namespace App\Policies;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PhotoPolicy
{
    public function create(User $user): Response
    {
        return $user->is_admin
            ? Response::allow()
            : Response::deny('Добавлять фото в галерею может только администратор.');
    }

    public function delete(User $user, Photo $photo): Response
    {
        return $user->is_admin || $photo->user_id === $user->id
            ? Response::allow()
            : Response::deny('Удалить фото может только его автор или администратор.');
    }
}
