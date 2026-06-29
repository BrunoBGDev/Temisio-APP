<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $owner = Role::findOrCreate('owner');
        $admin = Role::findOrCreate('admin');
        $manager = Role::findOrCreate('manager');
        $member = Role::findOrCreate('member');
        $viewer = Role::findOrCreate('viewer');

        /*
        |--------------------------------------------------------------------------
        | Owner
        |--------------------------------------------------------------------------
        */

        $owner->syncPermissions(
            Permission::all()
        );

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        $admin->syncPermissions(
            Permission::whereNotIn('name', [
                'workspaces.delete',
            ])->get()
        );

        /*
        |--------------------------------------------------------------------------
        | Manager
        |--------------------------------------------------------------------------
        */

        $manager->syncPermissions([
            'projects.view',
            'projects.update',
            'tasks.view',
            'tasks.create',
            'tasks.update',
            'tasks.complete',
            'tasks.assign',
            'tasks.comment',
            'events.view',
            'events.create',
            'events.update',
            'goals.view',
            'goals.create',
            'goals.update',
            'habits.view',
            'habits.create',
            'habits.update',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Member
        |--------------------------------------------------------------------------
        */

        $member->syncPermissions([
            'projects.view',
            'tasks.view',
            'tasks.create',
            'tasks.update',
            'tasks.comment',
            'events.view',
            'goals.view',
            'habits.view',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Viewer
        |--------------------------------------------------------------------------
        */

        $viewer->syncPermissions([
            'projects.view',
            'tasks.view',
            'events.view',
            'goals.view',
            'habits.view',
        ]);
    }
}
