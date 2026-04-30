<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Request;

abstract class QuantumHelper
{
    public static function assets($path)
    {
        return asset('quantum/' . $path);
    }

    public static function breadcrumb($title = null, $paths = [])
    {
        foreach (static::menuWithActive($paths[0]['route'] ?? null) as $section) {
            $sect = ['label' => $section['label']];

            foreach ($section['items'] as $item) {
                if (empty($home) && static::isHomeRoute($item['route'] ?? null)) {
                    $home = $item;
                    continue;
                }

                if (!empty($item['items'])) {
                    foreach ($item['items'] as $sub) {
                        if (empty($sub['route'])) {
                            continue;
                        }

                        if (empty($home) && static::isHomeRoute($sub['route'])) {
                            $home = $item;
                            continue;
                        }

                        if (empty($breadcrumb) && !empty($sub['active'])) {
                            $breadcrumb = [$sect, $item, $sub];
                        }
                    }
                }

                if (empty($item['route'])) {
                    continue;
                }

                if (empty($breadcrumb) && !empty($item['active'])) {
                    $breadcrumb = [$sect, $item];
                }

                if (!empty($breadcrumb) && !empty($home)) {
                    break 2;
                }
            }
        }

        if (!isset($breadcrumb)) {
            $breadcrumb = [];
        }

        // home di awal breadcrumb
        if (!empty($home)) {
            array_unshift($breadcrumb, $home);
        }

        // breadcrumb di luar menu
        if (empty($paths)) {
            // tambah title jika kosong atau yang terakhir bukan halaman sekarang
            $activeLast = true;
            if (!empty($breadcrumb) && !empty($title)) {
                $last = $breadcrumb[count($breadcrumb) - 1];
                if (!static::isActiveRoute($last['route'] ?? null, true)) {
                    $activeLast = false;
                }
            }

            if (empty($breadcrumb) || empty($activeLast)) {
                $breadcrumb[] = ['label' => $title];
            }
        } else {
            foreach (array_slice($paths, 1) as $path) {
                if (empty($path['label'])) {
                    continue;
                }

                $breadcrumb[] = $path;
            }
        }

        return $breadcrumb;
    }

    public static function menuWithActive($route = null)
    {
        $menus = static::menu();

        foreach ($menus as $i => $menu) {
            foreach ($menu['items'] as $j => $item) {
                if (!empty($item['route'])) {
                    if (empty($route) ? static::isActiveRoute($item['route']) : $item['route'] == $route) {
                        $menus[$i]['items'][$j]['active'] = true;
                    }
                } elseif (!empty($item['items'])) {
                    foreach ($item['items'] as $k => $sub) {
                        if (empty($route) ? static::isActiveRoute($sub['route']) : $sub['route'] == $route) {
                            $menus[$i]['items'][$j]['items'][$k]['active'] = true;
                        }
                    }
                }
            }
        }

        return $menus;
    }

    public static function isActiveRoute($route, $strict = false)
    {
        return !empty($route) && (Request::is($route) || (empty($strict) && Request::is($route . '/*')));
    }

    public static function isHomeRoute($route)
    {
        return !empty($route) && $route == substr(route('root', absolute: true), 1, strlen($route));
    }

    abstract public static function logo();
    abstract public static function menu();
    abstract public static function applications();
    abstract public static function title();
    abstract public static function user();
}
