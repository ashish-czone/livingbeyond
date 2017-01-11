@extends('admin::layouts.default')
@section('content')


<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Permissions
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box">
        <div class="box-header with-border">
       <!--     <h3 class="box-title">Permissions</h3>-->
            <a href="<?php echo route('permission.create');?>"><button type="button" class="btn btn-primary btn-flat" style="float: right">Add New</button></a>

        </div>

        <!-- /.box-header -->
        <div class="box-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <th style="width: 10px">#</th>
                    <th>Title</th>
                    <th>Permission Group Name</th>
                    <th style="width: 40px">Update</th>
                    <th style="width: 40px">Delete</th>
                </tr>
                <?php $cnt = 1;
                foreach ($permissions as $data) { ?>

                    <tr>
                        <th scope="row">{{$cnt++}}</th>
                        <td align="left"><?php echo @$data->permission_title?></td>
                        <td align="left"><?php echo @$data->permission_group_title?></td>
                        <td><a href="<?php echo route('permission.edit', ['id' => $data->permission_id]);?>">Edit</a></td>
                        <td><a href="" data-url="<?php echo route('permission.delete', @$data->permission_id);?>" class="delete-authorization">Delete</a></td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</section>

@stop
