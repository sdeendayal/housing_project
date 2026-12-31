<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (empty($roles)) {
            $roles = ['default'];
        }

        if (! Auth::check()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
            }
            $firstRole = $roles[0];
            $loginUrl = $this->loginUrlForRole($firstRole);
            return redirect()->guest($loginUrl);
        }

        $user = Auth::user();
        $userRole = $user->roleSlug();

        $authorized = false;
        foreach ($roles as $role) {
            if ($role === 'citizen') {
                if ($userRole === 'citizen') {
                    $authorized = true;
                    break;
                }
            } elseif ($role === 'villager') {
                if ($userRole === 'villager') {
                    $authorized = true;
                    break;
                }
            } elseif (in_array($role, ['department', 'departmental'], true)) {
                if (in_array($userRole, ['department', 'departmental', 'admin', 'director', 'state_officer', 'super_admin'], true)) {
                    $authorized = true;
                    break;
                }
            } elseif (in_array($role, ['ews_developer', 'developer'], true)) {
                if (in_array($userRole, ['ews_developer', 'developer'], true)) {
                    $authorized = true;
                    break;
                }
            } elseif (in_array($role, ['ews_stp', 'stp'], true)) {
                if (in_array($userRole, ['ews_stp', 'stp'], true)) {
                    $authorized = true;
                    break;
                }
            } else {
                if ($userRole === $role) {
                    $authorized = true;
                    break;
                }
            }
        }

        if (! $authorized) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
            }

            if (in_array($userRole, [
                'citizen', 'villager', 'mmgav_bdeo',
                'district_officer', 'district_ceo', 'dc',
                'department', 'departmental', 'admin', 'director', 'state_officer', 'super_admin',
                'ews_user', 'ews_developer', 'developer', 'ews_stp', 'stp', 'ews_tcp', 'tcp', 'ews_department',
            ], true)) {
                $ownDashboard = $user->dashboardRoute();
                if ($request->fullUrl() !== $ownDashboard && $request->url() !== $ownDashboard) {
                    return redirect($ownDashboard)->with('error', 'Unauthorized access. Redirected to your dashboard.');
                }
            }

            Auth::logout();
            $firstRole = $roles[0];
            return redirect($this->loginUrlForRole($firstRole))->with('error', 'Unauthorized access.');
        }

        return $next($request);
    }

    private function loginUrlForRole(string $role): string
    {
        return match ($role) {
            'citizen' => route('citizen.login'),
            'villager' => route('mmgav.villager.login'),
            'mmgav_bdeo' => route('mmgay.bdo.login'),
            'district_ceo', 'dc', 'super_admin' => route('mmgay.login'),
            'district_officer' => route('pp.department.login'),
            'department', 'departmental' => route('login'),
            'ews_user' => route('ews.citizen.login'),
            'ews_developer', 'developer' => route('ews.developer.login'),
            'ews_stp', 'stp' => route('ews.stp.login'),
            'ews_tcp', 'tcp' => route('ews.tcp.login'),
            'ews_department' => route('ews.department.login'),
            'mmgay-dtp' => route('pp.dtp.login'),
            default => route('login'),
        };
    }
}
