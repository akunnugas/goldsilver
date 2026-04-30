<?php

namespace App\Enums;

enum ChangelogType: string
{
    case NEW_FEATURE = 'new_feature';
    case IMPROVEMENT = 'improvement';
    case BUG_FIX = 'bug_fix';
    case SECURITY_UPDATE = 'security_update';
    case DEPRECATION = 'deprecation';

    public static function options(): array
    {
        return [
            self::NEW_FEATURE->value => 'New Feature',
            self::IMPROVEMENT->value => 'Improvement',
            self::BUG_FIX->value => 'Bug Fix',
            self::SECURITY_UPDATE->value => 'Security Update',
            self::DEPRECATION->value => 'Deprecation',
        ];
    }

    /**
     * Urutan tampil tipe di halaman changelog public (bisa diubah untuk menukar posisi).
     */
    public static function displayOrder(): array
    {
        return [
            self::NEW_FEATURE->value,
            self::IMPROVEMENT->value,
            self::BUG_FIX->value,
            self::SECURITY_UPDATE->value,
            self::DEPRECATION->value,
        ];
    }
}
