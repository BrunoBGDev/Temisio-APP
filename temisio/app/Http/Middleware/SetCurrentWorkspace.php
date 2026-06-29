<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Workspace;

class SetCurrentWorkspace
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if (!auth()->check()) {
            return $next($request);
        }

        $workspace = auth()
            ->user()
            ->workspaces()
            ->where('uuid', session('workspace'))
            ->first();

        if (!$workspace) {

            $workspace = auth()
                ->user()
                ->workspaces()
                ->first();

            session([
                'workspace' => $workspace->uuid
            ]);
        }

        app()->instance(
            Workspace::class,
            $workspace
        );

        return $next($request);
    }
}
