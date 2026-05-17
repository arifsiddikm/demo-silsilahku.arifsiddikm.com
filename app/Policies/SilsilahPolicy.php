<?php

namespace App\Policies;

use App\Models\Silsilah;
use App\Models\User;

class SilsilahPolicy
{
    public function view(User $user, Silsilah $silsilah): bool
    {
        return $user->id === $silsilah->user_id;
    }
    public function update(User $user, Silsilah $silsilah): bool
    {
        return $user->id === $silsilah->user_id;
    }
    public function delete(User $user, Silsilah $silsilah): bool
    {
        return $user->id === $silsilah->user_id;
    }
}
