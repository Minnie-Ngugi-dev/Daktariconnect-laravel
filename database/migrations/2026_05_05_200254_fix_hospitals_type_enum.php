<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixHospitalsTypeEnum extends Migration
{
    public function up()
    {
        // MySQL way to modify ENUM values
        DB::statement("ALTER TABLE hospitals MODIFY COLUMN type ENUM('public', 'private', 'mission', 'faith-based') NOT NULL");
    }

    public function down()
    {
        DB::statement("ALTER TABLE hospitals MODIFY COLUMN type ENUM('public', 'private', 'mission') NOT NULL");
    }
}