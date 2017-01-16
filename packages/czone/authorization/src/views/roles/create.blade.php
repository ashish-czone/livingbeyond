@extends('admin::layouts.default')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Add/Update Role
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="box box-default ">
        <?php echo Form::open(['route' => array('admin.role.store',@$defaults['role_id']), 'class' => 'ajax-form']) ?>
        <div class="box box-primary ">
            <div class="box-header with-border">
                <h3 class="box-title">Role</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->

            <div class="box-body">
                <div class="callout callout-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                <div class="col-xs-5">
                        <label for="exampleInputEmail1">Title</label>
                        <input class="form-control" name="title" placeholder="Name *" type="text" value="<?php echo @$defaults['title']?>">                            </div>

                    </div>

            <div class="box-footer">
                <button type="submit" class="btn btn-primary btn-flat js-submit">Submit</button>
            </div>

                </div>
                <!-- /.box-body -->

            <?php echo Form::close() ?>
        </div>

</section>

@stop
