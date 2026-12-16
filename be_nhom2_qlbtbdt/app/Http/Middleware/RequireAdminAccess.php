<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user->trang_thai || !in_array($user->vai_tro, ['admin', 'staff'], true)) {
            return response()->json([
                'status' => false,
                'message' => 'Không đủ quyền hạn quản trị',
            ], 403);
        }

        return $next($request);
    }
}
