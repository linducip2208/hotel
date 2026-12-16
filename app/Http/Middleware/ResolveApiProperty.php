<?php

namespace App\Http\Middleware;

use App\Models\Property;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bind current_property untuk request API yang terautentikasi (Sanctum).
 *
 * API routes tidak memakai session web, jadi ResolveCurrentProperty tidak bisa
 * dipakai. Property diambil dari user yang terautentikasi; user global
 * (property_id null) boleh memilih lewat header X-Property-Id atau memakai
 * properti aktif pertama. Request tanpa user (mis. webhook publik) dibiarkan
 * lewat tanpa binding.
 */
class ResolveApiProperty
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->bound('current_property') && app('current_property')) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $property = null;
        $headerId = $request->header('X-Property-Id');

        if ($headerId && $user->property_id === null) {
            $property = Property::find((int) $headerId);
        } elseif ($user->property_id !== null) {
            // User ter-scope hanya boleh memakai propertinya sendiri; header
            // ke properti lain diabaikan (fallback ke properti sendiri).
            $property = Property::find($user->property_id);
        }

        if (! $property && $user->property_id === null) {
            $property = Property::where('is_active', true)->orderBy('id')->first()
                ?? Property::orderBy('id')->first();
        }

        if (! $property) {
            return response()->json([
                'message' => 'Properti aktif tidak ditemukan untuk pengguna ini.',
            ], 403);
        }

        app()->instance('current_property', $property);

        return $next($request);
    }
}
