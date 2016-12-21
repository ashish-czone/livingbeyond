@extends('authentication::layouts.default')
@section('content')
<div>
    <p style="margin-left: 308px;"><a href="<?php echo route('permissionGroup.create',['']);?>" class="btn-success">Add New</a></p>
    <h1><small>Permission Groups List</small></h1>
</div>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>#</th>
        <th>Title</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    </thead>
    <tbody>
    <?php $cnt = 1;
    foreach ($permissions_groups as $data){
        ?>

        <tr>
            <th scope="row">{{$cnt++}}</th>
            <td align="left">{{ucwords(@$data->title)}}</td>
            <td><a href="<?php echo route('permissionGroup.create', $data['id']);?>">Edit</a></td>
            <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('permissionGroup.delete', $data['id']);?>">Delete</a></td>

        </tr>
    <?php }?>
    </tbody>
</table>
@stop
