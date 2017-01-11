@extends('admin::layouts.default')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Roles
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box">
        <div class="box-header with-border">
<!--            <h3 class="box-title">Roles</h3>
-->            <a href="<?php echo route('role.create');?>"><button type="button" class="btn btn-primary btn-flat" style="float: right">Add New</button></a>

        </div>

        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Title</th>
                    <th style="width: 40px">Update</th>
                    <th style="width: 40px">Delete</th>
                </tr>
                <?php $cnt = 1;
                foreach ($roles as $data) { ?>

                    <tr>
                        <td>{{@$cnt++}}</td>
                        <td align="left">{{ucwords(@$data->title)}}</td>
                        <td><a href="<?php echo route('role.edit', ['id' => $data['role_id']]); ?>">Update</a></td>
                        <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('role.delete', $data['role_id']); ?>">Delete</a></td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</section>

@stop
