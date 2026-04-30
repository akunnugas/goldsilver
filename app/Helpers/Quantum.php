<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class Quantum extends QuantumHelper
{
    public static function logo()
    {
        return asset('assets/images/logo.png');
    }

    public static function menu()
    {
        $menu = [];

        $activeApplication = session()->get('active-application');
        if (!isset($activeApplication)) {
            $menu = [
                [
                    'label' => 'Menu Utama',
                    'items' => [
                        ['label' => 'Beranda', 'icon' => 'home', 'route' => 'panel/home'],
                        ['label' => 'Aplikasi', 'icon' => 'inbox-stack', 'route' => 'panel/applications'],
                        ['label' => 'Akun', 'icon' => 'user-group', 'route' => 'panel/accounts']
                    ]
                ]
            ];
        } else {
            $menu = [
                [
                    'label' => 'Menu Utama',
                    'items' => [
                        ['label' => 'Guide', 'icon' => 'clipboard-document-check', 'route' => 'apps/guides'],
                        ['label' => 'Panduan Kerja', 'icon' => 'map', 'route' => 'apps/navigations'],
                        ['label' => 'Modul', 'icon' => 'archive-box', 'route' => 'apps/modules'],
                        ['label' => 'Role', 'icon' => 'shield-exclamation', 'route' => 'apps/roles'],
                    ]
                ],
                [
                    'label' => 'Fitur Rating',
                    'items' => [
                        ['label' => 'Manajemen Pertanyaan', 'icon' => 'question-mark-circle', 'route' => 'apps/rating-questions'],
                        ['label' => 'Manajemen Modul & Siklus', 'icon' => 'cube', 'route' => 'apps/rating-module-cycles'],
                        ['label' => 'Kualitas Modul', 'icon' => 'clipboard', 'route' => 'apps/rating-quality'],
                        ['label' => 'Grafik Kualitas', 'icon' => 'chart-bar', 'route' => 'apps/rating-chart'],
                        ['label' => 'Pengaturan Rating', 'icon' => 'star', 'route' => 'apps/ratings'],
                    ]
                ],
                [
                    'label' => 'Monitoring',
                    'items' => [
                        ['label' => 'Klien', 'icon' => 'building-library', 'route' => 'apps/clients'],
                        ['label' => 'Pengguna', 'icon' => 'users', 'route' => 'apps/users'],
                    ]
                ],
                [
                    'label' => 'Knowledgebase',
                    'items' => [
                        ['label' => 'Artikel', 'icon' => 'newspaper', 'route' => 'apps/articles'],
                        ['label' => 'Daftar Isi', 'icon' => 'bars-3-bottom-left', 'route' => 'apps/table-of-contents'],
                        ['label' => 'Changelog', 'icon' => 'clock', 'route' => 'apps/changelogs'],
                        // ['label' => 'Tag Artikel', 'icon' => 'tag', 'route' => 'apps/tags'],
                    ]
                ],
                [
                    'label' => 'Dokumentasi',
                    'items' => [
                        ['label' => 'Integrasi Aplikasi', 'icon' => 'book-open', 'route' => 'apps/integration'],
                    ]
                ]
            ];

            if (!config('app.helper')) {
                unset($menu[0]['items'][0]);
            }
        }
        return $menu;
    }

    public static function applications()
    {
        $user = Auth::user();
        $applicationsPermissions = $user->applicationPermissions()->get();
        return $applicationsPermissions->map(function ($item) {
            return [
                'id' => $item->application->id,
                'name' => $item->application->name,
                'logo' => $item->application->logo_url,
                'application_id' => $item->application->application_id,
            ];
        })->toArray();
    }

    public static function title()
    {
        return 'Quick Navigation';
    }

    public static function user()
    {
        $user = Auth::user();
        if (empty($user)) {
            return null;
        }

        return [
            'name' => $user->name,
            'module' => $user->module ?? $user->name,
            'role' => $user->role ?? $user->email,
            'profile' => $user->profile_url ?? null,
        ];
    }
}
