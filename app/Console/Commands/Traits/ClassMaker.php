<?php

namespace App\Console\Commands\Traits;

use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\File\Exception\CannotWriteFileException;

trait ClassMaker
{
    /**
     * Cek apakah tidak boleh membuat file class.
     *
     * @param string $path
     *
     * @return bool
     */
    protected function makeIsNotAllowed(string $path): bool
    {
        $dir = dirname($path);
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }

        // karena option overwrite umum
        if (file_exists($path) && empty($this->option('overwrite'))) {
            return true;
        }

        return false;
    }

    /**
     * Membuat file class.
     *
     * @param string $path
     * @param string $str
     *
     * @return bool
     */
    protected function makeFile(string $path, string $str): bool
    {
        if (@file_put_contents($path, $str) === false) {
            throw new CannotWriteFileException;
        }

        return true;
    }
}
