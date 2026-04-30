<?php

namespace App\Helpers;

use App\Helpers\Traits\CMSService;

class CMS
{
    use CMSService;
    
    public static function getServices()
    {
        return [
            'siakad' => [
                'name' => 'SiAkadCloud',
                'product_id' => 'SIA',
                'fields' => ['kodeklien', 'namaklien', 'url', 'namapegawai'],
            ],
            'gofeeder' => [
                'name' => 'GoFeeder',
                'product_id' => 'GFC',
                'fields' => ['kodeklien', 'namaklien', 'url', 'namapegawai'],
            ],
        ];
    }
}
