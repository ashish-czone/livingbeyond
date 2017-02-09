<?php

use Illuminate\Database\Migrations\Migration;

class AuthorizationPermissionGroupInsertData extends Migration
{

    public function up()
    {
        //Model::unguard();
        $permission_group = ['title' => 'Documents'];
        $p_group_id = DB::table('authorization_permission_group')
                            ->insertGetId($permission_group);

        DB::table('authorization_permission')
            ->insert([
            ['title' => 'documents.view', 'alias' => 'documents.can_view_documents', 'group_id' => $p_group_id],
            ['title' => 'documents.create', 'alias' => 'documents.can_create_documents', 'group_id' => $p_group_id],
            ['title' => 'documents.edit', 'alias' => 'documents.can_edit_documents', 'group_id' => $p_group_id],
            ['title' => 'documents.delete', 'alias' => 'documents.can_delete_documents', 'group_id' => $p_group_id]
        ]);
    }
    public function down()
    {
        DB::table('authorization_permission')
            ->where('alias', 'documents.can_view_documents')
            ->where('alias', 'documents.can_create_documents')
            ->where('alias', 'documents.can_edit_documents')
            ->where('alias', 'documents.can_delete_documents')
            ->delete();

        DB::table('authorization_permission_group')
            ->where('title', 'Documents')
            ->delete();
    }
}