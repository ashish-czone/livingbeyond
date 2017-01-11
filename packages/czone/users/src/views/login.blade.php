@extends('frontend::layouts.default')
@section('content')


                <h1><small>USER LOGIN</small></h1>

                <?php echo Form::open(['route' => 'login', 'class' => 'ajax-form']) ?>
                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>
                <br>
                <div class="form-group">
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text">

                </div>


                <div class="form-group">
                    <input class="form-control" id="" name="password" placeholder="Password *" type="password">

                </div>

                <button type="submit" class="btn btn-success js-submit">Submit</button>
                <a href="{{route('user.forgotPassword')}}">Forgot Password</a>
                <?php echo Form::close() ?>

@stop
