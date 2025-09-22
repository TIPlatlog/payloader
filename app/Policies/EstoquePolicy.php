<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Estoque;
use Illuminate\Auth\Access\HandlesAuthorization;

class EstoquePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_estoque');
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Estoque  $estoque
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, Estoque $estoque): bool
    {
        return $user->can('view_estoque');
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user): bool
    {
        return $user->can('create_estoque');
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Estoque  $estoque
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, Estoque $estoque): bool
    {
        return $user->can('update_estoque');
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Estoque  $estoque
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, Estoque $estoque): bool
    {
        return $user->can('delete_estoque');
    }

    /**
     * Determine whether the user can bulk delete.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function deleteAny(User $user): bool
    {
        return $user->can('delete_any_estoque');
    }

    /**
     * Determine whether the user can permanently delete.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Estoque  $estoque
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Estoque $estoque): bool
    {
        return $user->can('force_delete_estoque');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_estoque');
    }

    /**
     * Determine whether the user can restore.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Estoque  $estoque
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Estoque $estoque): bool
    {
        return $user->can('restore_estoque');
    }

    /**
     * Determine whether the user can bulk restore.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_estoque');
    }

    /**
     * Determine whether the user can replicate.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Estoque  $estoque
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function replicate(User $user, Estoque $estoque): bool
    {
        return $user->can('replicate_estoque');
    }

    /**
     * Determine whether the user can reorder.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_estoque');
    }

}
