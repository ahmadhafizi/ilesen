<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLookupIndexes extends Migration
{
    private const INDEXES = [
        'payments'              => ['application_id', 'model_id'],
        'requestors'            => ['application_id'],
        'addresses'             => ['application_id', 'permit_id'],
        'application_licenses'  => ['application_id'],
        'store_signs'           => ['application_id'],
        'hawkers'               => ['permit_id'],
        'file_permit_documents' => ['permit_id'],
        'amendment_items'       => ['amendment_id'],
        'renews'                => ['model_id'],
    ];

    public function up()
    {
        foreach (self::INDEXES as $name => $columns) {
            Schema::table($name, function (Blueprint $table) use ($columns) {
                foreach ($columns as $column) {
                    $table->index($column);
                }
            });
        }
    }

    public function down()
    {
        foreach (self::INDEXES as $name => $columns) {
            Schema::table($name, function (Blueprint $table) use ($columns) {
                foreach ($columns as $column) {
                    $table->dropIndex([$column]);
                }
            });
        }
    }
}
