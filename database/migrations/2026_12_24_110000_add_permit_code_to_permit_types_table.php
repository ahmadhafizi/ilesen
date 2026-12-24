<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddPermitCodeToPermitTypesTable extends Migration
{
    public function up()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->string('permit_code')->nullable()->after('activity_code');
        });

        $permit_codes = [
            1  => 'LP02',
            2  => 'LP24',
            3  => 'LP06',
            4  => 'LP07',
            5  => 'LP07',
            6  => 'LP23',
            7  => 'LP04',
            8  => 'LP14',
            9  => 'LP03',
            10 => 'LP16',
            11 => 'LP24',
            12 => 'LP17',
            13 => 'LP15',
            14 => 'LP13',
            15 => 'LP11',
        ];
        foreach ($permit_codes as $id => $permit_code) {
            DB::table('permit_types')->where('id', $id)->update(['permit_code' => $permit_code]);
        }

        $activity_codes = [2 => '11180', 5 => '11010', 6 => '11192', 11 => '11180'];
        foreach ($activity_codes as $id => $activity_code) {
            DB::table('permit_types')->where('id', $id)->whereNull('activity_code')->update(['activity_code' => $activity_code]);
        }
    }

    public function down()
    {
        Schema::table('permit_types', function (Blueprint $table) {
            $table->dropColumn('permit_code');
        });
    }
}
