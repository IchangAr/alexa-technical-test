<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SetPostgresRlsContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $office = Auth::check() ? Auth::user()->office_access : '';
        DB::statement("SELECT set_config('app.current_office', ?, false)", [$office]);

        return $next($request);
    }
}