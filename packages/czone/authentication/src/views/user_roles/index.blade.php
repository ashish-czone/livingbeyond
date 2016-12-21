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
    <h1><small>User Roles</small></h1>
</div>
<table class="table table-bordered">
    <thead>
    <?php echo Form::open(['route' => array('userRoles.store'), 'id' => '']) ?>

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
                    <option value="{{$data['id']}}"><?php echo $data['title'] ?></option>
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
        <th>User Name</th>
        <th>Delete</th>
    </tr>
    </thead>
    <tbody>
    <?php $cnt = 1;
    foreach ($user_roles as $data){
        ?>

        <tr>
            <th scope="row">{{$cnt++}}</th>
            <td align="left">{{ucwords(@$data->role_title)}}</td>
            <td align="left"><?php echo @$data->name?></td>
            <td><a onclick="return confirm('Are U sure Delete')" href="<?php echo route('userRoles.delete', @$data->user_role_id);?>">Delete</a></td>

        </tr>
    <?php }?>
    </tbody>
</table>
@stop
