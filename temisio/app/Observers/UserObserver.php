<?php

namespace App\Observers;

use App\Models\User;
use App\Models\Workspace;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $workspace = Workspace::create([

            'owner_id' => $user->id,

            'name' => "{$user->name}'s Workspace",

            'slug' => Str::slug($user->name).'-'.Str::random(5),

            'is_personal' => true,

            'is_active' => true,
        ]);

        $workspace->users()->attach($user);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
