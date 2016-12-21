@extends('authentication::layouts.default')
@section('content')
<div>
    <p style="margin-left: 308px;"><a href="<?php echo route('role.create',['']);?>" class="btn-success">Add New</a></p>
    <h1><small>Roles List</small></h1>
</div>
<table class="table table-bordered">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
    </thead>
    <tbody>
    <?php $cnt = 1;
    foreach ($roles as $data){
        ?>

        <tr>
            <th scope="row">{{$cnt++}}</th>
            <td align="left">{{ucwords(@$data->title)}}</td>
            <td><a href="<?php echo route('role.create', $data['id']);?>">Edit</a></td>
            <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('role.delete', $data['id']);?>">Delete</a></td>

        </tr>
    <?php }?>
    </tbody>
</table>
@stop
