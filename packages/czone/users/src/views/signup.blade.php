@extends('frontend::layouts.default')
@section('content')

                <h1><small>USER REGISTRATION</small></h1>
                <?php echo Form::open(['route' => 'registration.store', 'class' => 'ajax-form']) ?>
<div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>

<br>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text">

                </div>


                <div class="form-group">
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text">

                </div>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="mobile" placeholder="Mobile" type="text">

                </div>

                <div class="form-group">
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password">

                </div>
                <div class="form-group">
                    <input class="form-control" id="" name="confirm_password" placeholder="Confirm Password *" type="password">

                </div>

                <button type="submit" class="btn btn-success js-submit">Submit</button>
                <?php echo Form::close() ?>



@stop
