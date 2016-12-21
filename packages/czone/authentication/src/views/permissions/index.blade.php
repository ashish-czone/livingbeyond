@extends('authentication::layouts.default')
@section('content')
<div>
    <p style="margin-left: 308px;"><a href="<?php echo route('permission.create',['']);?>" class="btn-success">Add New</a></p>
    <h1><small>Permissions List</small></h1>
</div>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Permission Group Name</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    </thead>
    <tbody>
    <?php $cnt = 1;
    foreach ($permissions as $data){

       // dd($data->permission_title);
        ?>

        <tr>
            <th scope="row">{{$cnt++}}</th>
            <td align="left"><?php echo @$data->permission_title?></td>
            <td align="left"><?php echo @$data->permission_g_title?></td>
            <td><a href="<?php echo route('permission.create', @$data->permission_id);?>">Edit</a></td>
            <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('permission.delete', @$data->permission_id);?>">Delete</a></td>

        </tr>
    <?php }?>
    </tbody>
</table>
@stop
