@extends('admin.layouts.default')
@section('content')

        <!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Users
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box">
        <!--  <div class="box-header with-border">-->
        <!--    <h3 class="box-title">User Roles</h3>-->

        @if($errors->any())
            <div class="alert alert-danger" style="font-size: 13px;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

                    <!--      </div>-->

            <!-- /.box-header -->
            <div class="box-body">

                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Role</th>
                        <th>User Name</th>
                        <th>Email</th>
                        <th style="width: 40px">Update</th>
                        <th style="width: 40px">Delete</th>
                    </tr>
                    <?php $cnt = 1;
                    foreach ($users as $data){
                    ?>

                    <tr>
                        <th scope="row">{{$cnt++}}</th>
                        <td align="left">{{ucwords(@$data->role_title)}}</td>
                        <td align="left">{{ucwords(@$data->name)}}</td>
                        <td align="left"><?php echo @$data->email?></td>
                        <td><a href="<?php echo route('permissionGroup.edit', ['id' => @$data->user_role_id]); ?>">Update</a></td>
                        <td><a href="<?php echo route('userRoles.delete', @$data->user_role_id);?>">Delete</a></td>

                    </tr>
                    <?php }?>
                    </tbody>
                </table>
            </div>

    </div>

</section>
@stop
