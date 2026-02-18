<?php

namespace Modules\Litabmas\Models;

use Modules\Core\Models\Model;
use Modules\DMS\Models\Dokumen;

class DokumenPetunjukTeknis extends Model
{
    /**
     * Nama tabel yang terkait dengan model.
     */
    protected $table = 'litabmas.dokumen_petunjuk_teknis';

    /**
     * Atribut yang dapat diisi secara massal.
     */
    protected $fillable = [
        'id_dokumen',
        'nama_dokumen_teknis',
        'jenis_dokumen_teknis',
        'apakah_aktif',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'apakah_aktif' => 'boolean',
    ];

    /**
     * Relasi ke modul DMS (Document Management System).
     */
    public function dokumen()
    {
        return $this->belongsTo(Dokumen::class, 'id_dokumen');
    }
}