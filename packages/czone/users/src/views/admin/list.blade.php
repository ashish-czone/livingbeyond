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
                    <thead>
                    <?php echo Form::open(['route' => array('userRoles.store')]) ?>

                    <tr>

                        <td>
                            <select class="form-control" name="user_id">
                                <option value=""> -- Users -- </option>
                                <?php foreach ($users as $userData){
                                ?>
                                <option value="{{$userData->id}}"><?php echo $userData->name ?></option>
                                <?php }?>

                            </select>
                        </td>
                        <td>
                            <select class="form-control" name="role_id">
                                <option value=""> -- Role -- </option>
                                <?php
                                foreach ($roles as $data){
                                ?>
                                <option value="{{$data['role_id']}}"><?php echo $data['title'] ?></option>
                                <?php }?>

                            </select>
                        </td>

                        <td><button type="submit" class="btn btn-primary btn-flat">Add New</button></td>
                    </tr>
                    <?php echo Form::close() ?>
                    </thead>
                </table>
                <table class="table table-bordered">
                    <tbody>
                    <tr>
                        <th style="width: 10px">#</th>
                        <th>Role</th>
                        <th>User Name</th>
                        <th>Email</th>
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
                        <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('userRoles.delete', @$data->user_role_id);?>">Delete</a></td>

                    </tr>
                    <?php }?>
                    </tbody>
                </table>
            </div>

    </div>

</section>
@stop
