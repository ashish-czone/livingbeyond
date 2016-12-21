@extends('users::layouts.default')
@section('content')

<!-- Main Content -->
@section('content')

<div class="panel-body">
    @if (session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    <?php echo Form::open(['route' => 'user.forgotPassword', 'id' => 'forgot_password', 'class' => 'form-horizontal']) ?>

    <div class="form-group">
            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

            <div class="col-md-6">
                <input id="email" type="text" class="form-control" name="email">
            </div>
        </div>

        <div class="form-group">
            <div class="col-md-6 col-md-offset-4">
                <button type="submit" class="btn btn-primary">
                    Send Password Reset Link
                </button>
            </div>
        </div>
    <?php echo Form::close() ?>
</div>


@stop