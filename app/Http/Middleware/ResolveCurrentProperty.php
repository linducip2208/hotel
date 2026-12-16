<?php

namespace App\Http\Middleware;

use App\Models\Property;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCurrentProperty
{
    public function handle(Request $request, Closure $next): Response
    {
        $property = $this->resolve($request);

        if ($property) {
            app()->instance('current_property', $property);
            session(['current_property_id' => $property->id]);
        }

        return $next($request);
    }

    protected function resolve(Request $request): ?Property
    {
        $user = $request->user();

        // Header override hanya untuk superadmin (tanpa property_id sendiri).
        if ($id = $request->header('X-Property-Id')) {
            if ($user && $user->property_id === null) {
                $prop = Property::find((int) $id);
                if ($prop) {
                    return $prop;
                }
            } elseif ($user && (int) $user->property_id === (int) $id) {
                // User biasa hanya boleh memakai propertinya sendiri.
                return Property::find($user->property_id);
            }
            // Header tidak valid → abaikan, lanjut ke resolusi aman di bawah.
        }

        // Session id wajib milik user bila user terikat ke satu properti,
        // kecuali super_owner/manager yang boleh berpindah properti lewat sesi.
        if ($id = session('current_property_id')) {
            $prop = Property::find($id);
            if ($prop) {
                if ($user) {
                    $canSwitch = $user->property_id === null
                        || (int) $user->property_id === (int) $prop->id
                        || (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['super_owner', 'manager']));

                    if (! $canSwitch) {
                        // Session menunjuk properti lain → tolak, paksa properti milik user.
                        return Property::find($user->property_id);
                    }
                }

                return $prop;
            }
        }

        if ($user && $user->property_id) {
            return Property::find($user->property_id);
        }

        return null;
    }
}
