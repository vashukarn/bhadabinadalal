<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function create(User $user): bool
    {
        return $user->canPostMoreProperties();
    }

    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->owner_id;
    }

    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->owner_id;
    }
}
