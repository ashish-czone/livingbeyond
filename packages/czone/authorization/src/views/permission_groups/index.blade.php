@extends('admin::layouts.default')
@section('content')

<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Groups
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box">
        <div class="box-header with-border">
          <!--  <h3 class="box-title">Groups</h3>-->
            <a href="<?php echo route('permissionGroup.create');?>"><button type="button" class="btn btn-primary btn-flat" style="float: right">Add New</button></a>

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
                foreach ($permissions_groups as $data) { ?>

                    <tr>
                        <td>{{@$cnt++}}</td>
                        <td align="left">{{ucwords(@$data->title)}}</td>
                        <td><a href="<?php echo route('permissionGroup.edit', ['id' => $data['group_id']]); ?>">Update</a></td>
                        <td><a href="" data-url="<?php echo route('permissionGroup.delete', $data['group_id']); ?>" class="delete-authorization">Delete</a></td>

                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</section>
@stop
