<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $authUser): bool
    {
        return $authUser->can('viewAny.users');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $authUser, User $model): bool
    {
        return $authUser->can('view.users', $model);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $authUser): bool
    {
        return $authUser->can('create.users');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $authUser, User $model): bool
    {
        return $authUser->can('update.users', $model);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $authUser, User $model): bool
    {
        if (! $authUser->can('delete.users', $model)
            || $model->member()->exists()
            || $model->coach()->exists()
            || $model->hasRole('owner')) {
            return false;
        }

        return ! $model->hasRole('admin') || User::role(['admin', 'owner'])->count() > 1;
    }
}
