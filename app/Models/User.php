<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // Relations
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function parent()
    {
        return $this->hasOne(ParentGuardian::class);
    }

    // Helpers
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366f1&color=fff';
    }

    public function getPrimaryRoleAttribute(): string
    {
        return $this->roles->first()?->name ?? 'guest';
    }

    public function getDashboardRouteAttribute(): string
    {
        return match ($this->primary_role) {
            'superadmin', 'admin' => route('admin.dashboard'),
            'guru', 'wali_kelas' => route('guru.dashboard'),
            'siswa'               => route('siswa.dashboard'),
            'orang_tua'           => route('ortu.dashboard'),
            'keuangan'            => route('keuangan.dashboard'),
            'hrd'                 => route('hrd.dashboard'),
            default               => route('dashboard'),
        };
    }
}
