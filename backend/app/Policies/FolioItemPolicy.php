<?php

namespace App\Policies;

use App\Models\FolioItem;
use App\Models\User;

class FolioItemPolicy
{
    public function delete(User $user, FolioItem $item): bool
    {
        return $user->can('folio.adjust');
    }
}
