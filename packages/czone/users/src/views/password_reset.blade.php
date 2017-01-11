@extends('frontend::layouts.default')
@section('content')
<script>
    $(function() {

        $("form").on("submit", function () {

            $('.js-reset-password').attr('disabled', true).text('Loading..');

            $(this).ajaxSubmit({
                success: function (data) {

                    if (data.status == 'success') {

                        window.location = data.redirect_url
                    }
                    if (data.status == 'error') {

                        $('.js-reset-password').attr('disabled', false).text('Reset Password');

                        //var errors = $.parseJSON(data.details);
                        var errors = data.details;

                        var errorString = '';
                        $.each(errors, function( key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString = '<ul>'+errorString+'</ul>';
                        $('#someDivToDisplayErrors').html(errorString).show();
                    }

                },
                error: function(data){

                    $('.js-reset-password').attr('disabled', false).text('Reset Password');

                    var errors = $.parseJSON(data.responseText);

                    var errorString = '';
                    $.each(errors.details, function( key, value) {
                        errorString += '<li>' + value + '</li>';
                    });
                    errorString = '<ul>'+errorString+'</ul>';
                    $('#someDivToDisplayErrors').html(errorString).show();

                }

            });
            return false;
        })

    });

    //# sourceURL=forgotPassword.php.js

</script>

    <h1><small>RESET PASSWORD</small></h1>
    <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>
    <?php echo Form::open(['route' => 'user.restPassword.store', 'id' => 'resetPassword', 'class' => 'form-horizontal']) ?>
    <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group">
            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

            <div class="col-md-6">
                <input id="email" type="text" class="form-control" name="email" value="{{ $email or old('email') }}" >

            </div>
        </div>

        <div class="form-group">
            <label for="password" class="col-md-4 control-label">Password</label>

            <div class="col-md-6">
                <input id="password" type="password" class="form-control" name="password" >
            </div>
        </div>

        <div class="form-group">
            <label for="password-confirm" class="col-md-4 control-label">Confirm Password</label>
            <div class="col-md-6">
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" >

            </div>
        </div>

        <div class="form-group">
            <div class="col-md-6 col-md-offset-4">
                <button type="submit" class="btn btn-primary js-reset-password">
                    Reset Password
                </button>
            </div>
        </div>
    <?php echo Form::close() ?>

@stop