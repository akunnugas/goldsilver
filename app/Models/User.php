<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Traits\ModelScope;
use App\Models\Traits\ModelValidation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, SoftDeletes, HasFactory, Notifiable, ModelScope, ModelValidation {
        rules as protected traitRules;
    }


    const ROLE_SUPERADMIN = 'super_admin';
    const ROLE_ADMIN = 'admin';

    protected $guarded = [
        'id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'remember_token', 'user_secret'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    const RULES = [
        'name' => ['required' => true, 'maxlength' => 255],
        'email' => ['required' => true, 'maxlength' => 255, 'type' => 'email', 'unique' => true],
        'phone' => ['required' => false],
        'profile_url' => ['required' => false],
        'role' => ['in' => [self::ROLE_ADMIN, self::ROLE_SUPERADMIN]],
    ];

    /**
     * Get valid role name
     * 
     * @param string $role
     * @return string
     */
    public static function getValidRoleName($role): string
    {
        return match ($role) {
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_SUPERADMIN => 'Super Admin',
            default => 'Unknown',
        };
    }

    public function applicationPermissions()
    {
        return $this->hasMany(ApplicationPermission::class);
    }

    public function hasRole($role)
    {
        return $this->role === $role;
    }

    public static function detailRules()
    {
        return [
            'name' => [
                'required' => true,
                'name' => 'name',
                'label' => 'Nama',
                'placeholder' => 'Masukkan Nama'
            ],
            'email' => [
                'required' => true,
                'name' => 'email',
                'label' => 'Email',
                'placeholder' => 'Masukkan Email'
            ],
            'phone' => [
                'required' => false,
                'type' => 'number',
                'name' => 'phone',
                'label' => 'Nomer HP',
                'placeholder' => 'Masukkan Nomor HP'
            ],
            'role' => [
                'required' => true,
                'name' => 'role',
                'label' => 'Role',
                'type' => 'radio',
                'options' => [
                    [
                        'label' => static::getValidRoleName(self::ROLE_ADMIN),
                        'value' => self::ROLE_ADMIN,
                    ],
                    [
                        'label' => static::getValidRoleName(self::ROLE_SUPERADMIN),
                        'value' => self::ROLE_SUPERADMIN
                    ]
                ],
                'information' => 'Pilih role pengguna',
            ],
            'application_permissions' => [
                'required' => false,
                'name' => 'application_permissions',
                'label' => 'Perizinan Aplikasi',
                'type' => 'select2',
                'options' => Application::all()->map(
                    function ($application) {
                        return [
                            'label' => $application->name,
                            'value' => $application->id,
                        ];
                    }
                ),
                'placeholder' => 'Pilih Perizinan Aplikasi',
            ],
        ];
    }
}
