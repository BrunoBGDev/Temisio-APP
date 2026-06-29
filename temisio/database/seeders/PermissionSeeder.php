<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Permissions\WorkspacePermissions;
use App\Permissions\ProjectPermissions;
use App\Permissions\TaskPermissions;
use App\Permissions\EventPermissions;
use App\Permissions\GoalPermissions;
use App\Permissions\HabitPermissions;
use App\Permissions\SharedPermissions;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]
            ->forgetCachedPermissions();

        $groups = [
            WorkspacePermissions::class,
            ProjectPermissions::class,
            TaskPermissions::class,
            EventPermissions::class,
            GoalPermissions::class,
            HabitPermissions::class,
            SharedPermissions::class,
        ];

        foreach ($groups as $group) {

            foreach ($group::all() as $permission) {
                Permission::findOrCreate($permission);
            }
        }
    }
}
