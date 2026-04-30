<?php

namespace App\Helpers;

use Illuminate\Database\Schema\Blueprint as BlueprintBase;

class Blueprint extends BlueprintBase
{
    /**
     * Add the proper columns for a loggable table.
     *
     * @param bool $isSoftdelete default false
     * @return void
     */
    public function log(bool $isSoftdelete = false, bool $userLog = false): void
    {
        if ($userLog) {
            $this->userLog();
        }
        $this->timestampsTz();
        if ($isSoftdelete) {
            $this->softDeletes();
        }
    }

    public function userLog()
    {
        $this->bigInteger('created_by')->nullable();
        $this->foreign('created_by')->references('id')->on('users');
        $this->bigInteger('updated_by')->nullable();
        $this->foreign('updated_by')->references('id')->on('users');
        $this->bigInteger('deleted_by')->nullable();
        $this->foreign('deleted_by')->references('id')->on('users');
    }
}
