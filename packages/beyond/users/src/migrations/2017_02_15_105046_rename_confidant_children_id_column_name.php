<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RenameConfidantChildrenIdColumnName extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('confidants', function($t) {
            $t->renameColumn('id', 'confidant_id');
        });

        Schema::table('children', function($t) {
            $t->renameColumn('id', 'children_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('confidants', function($t) {
            $t->renameColumn('confidant_id', 'id');
        });

        Schema::table('children', function($t) {
            $t->renameColumn('children_id', 'id');
        });
    }
}
