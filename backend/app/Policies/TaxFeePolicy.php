<?php

namespace App\Policies;

use App\Models\TaxFee;
use App\Models\User;

class TaxFeePolicy
{
    public function update(User $user, TaxFee $taxFee): bool
    {
        return $user->property_id === null || $user->property_id === $taxFee->property_id;
    }

    public function delete(User $user, TaxFee $taxFee): bool
    {
        return $user->property_id === null || $user->property_id === $taxFee->property_id;
    }
}
