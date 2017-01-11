@extends('admin::layouts.default')
@section('content')

        <!-- Content Header (Page header) -->

<section class="content-header">
    <h1>
        Manage User Roles
    </h1>
</section>

<!-- Main content -->
<section class="content">
    <?php echo Form::open(['route' => array('rolePermission.store'), 'class' => 'ajax-form']) ?>

    <div class="box">
        <!--<div class="box-header with-border">
            <h3 class="box-title">User Roles</h3>-->

            <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>

     <!--   </div>-->

        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered">
                <thead>

                <tr>
                    <td>
                        <select class="form-control js-role" name="role_id" data-url="<?php echo route('rolePermissions')?>">
                            <option value=""> -- Role -- </option>
                            <?php
                            foreach ($roles as $data){
                                ?>
                                <option value="{{$data['role_id']}}"><?php echo $data['title'] ?></option>
                            <?php }?>

                        </select>
                    </td>
                    <td><button type="submit" class="btn btn-primary btn-flat js-submit">Submit</button></td>
                </tr>
                <tbody  class="js-permissions">

                <?php echo view('authorization::role_permissions.lists', compact('groups', 'permissions', 'role_permisson_data'))?>
                </tbody>

                </thead>
            </table>

        </div>

    </div>
    <?php echo Form::close() ?>
</section>


@stop
