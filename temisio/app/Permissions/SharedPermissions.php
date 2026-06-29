<?php

namespace App\Permissions;
use App\Contracts\PermissionGroup;

final class SharedPermissions implements PermissionGroup
{
    public const SEARCH = 'shared.search';
    public const EXPORT = 'shared.export';
    public const IMPORT = 'shared.import';
    public const VIEW_DASHBOARD = 'shared.view_dashboard';
    public const VIEW_REPORTS = 'shared.view_reports';
    public const VIEW_ACTIVITY = 'shared.view_activity';

    public static function all(): array
    {
        return [
            self::SEARCH,
            self::EXPORT,
            self::IMPORT,
            self::VIEW_DASHBOARD,
            self::VIEW_REPORTS,
            self::VIEW_ACTIVITY,
        ];
    }
}
