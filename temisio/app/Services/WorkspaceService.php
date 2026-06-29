<?php

use App\Models\Workspace;

class WorkspaceService
{
    public function current(): ?Workspace
    {
        return session('workspace')
            ? Workspace::whereUuid(session('workspace'))->first()
            : null;
    }
}
