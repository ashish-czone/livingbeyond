@extends('authentication::layouts.default')
@section('content')
<div>
    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif
    <h1><small>Roll Permissions</small></h1>
</div>
<table class="table table-bordered">
    <thead>
    <?php echo Form::open(['route' => array('rolePermission.store'), 'id' => '']) ?>

    <tr>
        <td>
            <select class="form-control" name="role_id">
                <option value=""> -- Role -- </option>
                <?php
                foreach ($roles as $data){
                    ?>
                    <option value="{{$data['id']}}"><?php echo $data['title'] ?></option>
                <?php }?>

            </select>
        </td>
        <td>
            <select class="form-control" name="permission_id">
                <option value=""> -- Permission Group -- </option>
                <?php foreach ($permissions as $permissionData){
                ?>
                <option value="{{$permissionData->permission_id}}"><?php echo $permissionData->permission_g_title.':'.$permissionData->permission_title ?></option>
                <?php }?>

            </select>
        </td>
        <td><button type="submit" class="btn-success">Add</button></td>
    </tr>
    <?php echo Form::close() ?>
    </thead>
    </table>

<table class="table table-bordered">
    <thead>
    <tr>
        <th>#</th>
        <th>Role</th>
        <th>Permission</th>
        <th>Delete</th>
    </tr>
    </thead>
    <tbody>
    <?php $cnt = 1;
    foreach ($role_permissions as $data){
        ?>

        <tr>
            <th scope="row">{{$cnt++}}</th>
            <td align="left">{{ucwords(@$data->role_title)}}</td>
            <td align="left"><?php echo @$data->permission_g_title. ':'.@$data->permission_title?></td>
            <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('rolePermission.delete', @$data->role_permission_id);?>">Delete</a></td>

        </tr>
    <?php }?>
    </tbody>
</table>
@stop
