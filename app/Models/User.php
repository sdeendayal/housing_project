<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'private_purchaser_id',
        'password',
        'role',
        'scheme',
        'Is_Active',
        'Is_Deleted',
        'district_id',
        'district_name',
        'zone_id',
        'zone_name',
        'block_id',
        'block_name',
        'secure_id',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            if (empty($user->secure_id)) {
                $user->secure_id = md5(uniqid(microtime() . rand(), true));
            }
        });
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function roleType(): HasOne
    {
        return $this->hasOne(RoleType::class);
    }

    public function assignedRole(): ?Role
    {
        $this->loadMissing('roleType.role');

        return $this->roleType?->role;
    }

    public function hasRole(string $slug): bool
    {
        return $this->role === $slug;
    }

    public function roleSlug(): ?string
    {
        return $this->role;
    }

    /**
     * Check whether the account has been explicitly deactivated or soft-deleted.
     */
    public function isAccountDisabled(): bool
    {
        return $this->Is_Active === '0'
            || $this->Is_Active === 0
            || $this->Is_Deleted === '1'
            || $this->Is_Deleted === 1;
    }

    public function dashboardRoute(): string
    {
        $roleSlug = $this->roleSlug();
        if ($roleSlug === 'super_admin' || $this->role === 'super_admin') {
            return route('admin.dashboard');
        }
        if ($roleSlug === 'mmgav_bdeo' || $this->role === 'mmgav_bdeo') {
            return route('mmgay.bdo.dashboard');
        }
        if ($roleSlug === 'dc' || $this->role === 'dc') {
            return route('dc.dashboard');
        }
        if ($roleSlug === 'district_ceo' || $this->role === 'district_ceo') {
            return route('district.dashboard');
        }
        if ($this->scheme === 'MMGAY' && in_array($roleSlug, ['admin', 'department', 'director'], true)) {
            return route('admin.dashboard');
        }
        if (in_array($roleSlug, ['ews_stp', 'stp']) || $this->role === 'ews_stp') {
            return route('ews.stp.dashboard');
        }
        if ($roleSlug === 'ews_developer' || $this->role === 'ews_developer') {
            return route('ews.developer.dashboard');
        }
        if (in_array($roleSlug, ['ews_tcp', 'tcp']) || $this->role === 'ews_tcp') {
            return route('ews.tcp.dashboard');
        }

        // 1. Check database role routing (highly dynamic, does not require editing code)
        $role = $this->assignedRole();
        if ($role) {
            return $role->dashboardUrl();
        }

        // 2. Fallback matching using roleSlug()
        $roleSlug = $this->roleSlug();

        return match ($roleSlug) {
            'super_admin' => route('admin.dashboard'),
            'villager' => route('mmgav.villager.dashboard'),
            'citizen' => ($this->scheme === 'MMGAY') ? route('mmgav.villager.dashboard') : route('citizen.dashboard'),
            'district_ceo' => route('district.dashboard'),
            'dc' => route('dc.dashboard'),
            'mmgav_bdeo' => route('mmgay.bdo.dashboard'),
            'district_officer' => route('pp.officer.dashboard'),
            'department', 'admin', 'director', 'departmental', 'state_officer' => route('mmsay.dashboard'),
            'ews_department' => route('ews.department.dashboard'),
            'ews_user' => route('ews.dashboard'),
            'ews_developer' => route('ews.developer.dashboard'),
            'ews_stp', 'stp' => route('ews.stp.dashboard'),
            'ews_tcp', 'tcp' => route('ews.tcp.dashboard'),
            'mmgay-dtp' => route('pp.dtp.dashboard'),
            default => route('home'),
        };
    }
}
