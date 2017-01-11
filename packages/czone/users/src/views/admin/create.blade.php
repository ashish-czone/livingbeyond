@extends('admin::layouts.default')
@section('content')

                <h1><small>Add/Update Permission Group</small></h1>
                <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

                <br>
                <?php echo Form::open(['route' => array('permissionGroup.store',@$defaults['id']), 'id' => '']) ?>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="title" placeholder="Title *" type="text" value="<?php echo @$defaults['title']?>">

                </div>

                <button type="submit" class="btn btn-success js-customer">Submit</button>
                <?php echo Form::close() ?>



@stop
