@extends('frontend::layouts.default')
@section('content')
<script>
    $(function() {

        $("form").on("submit", function () {

            $('.js-forgot-password').attr('disabled', true).text('Loading..');

            $(this).ajaxSubmit({
                success: function (data) {

                    if (data.status == 'success') {

                        $('#forgot_password')[0].reset();
                        $('#someDivToDisplayErrors').removeClass('alert alert-danger');
                        $('#someDivToDisplayErrors').addClass('alert alert-success').html(data.details).show();
                        $('.js-forgot-password').text('Send Password Reset Link');
                    }
                    if (data.status == 'error') {

                        $('.js-forgot-password').attr('disabled', false).text('Send Password Reset Link');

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

                    $('.js-forgot-password').attr('disabled', false).text('Send Password Reset Link');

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

    <h1><small>FORGOT PASSWORD</small></h1>
    <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

    <br>
    <?php echo Form::open(['route' => 'user.forgotPassword', 'id' => 'forgot_password', 'class' => 'form-horizontal']) ?>

    <div class="form-group">
            <label for="email" class="col-md-4 control-label">E-Mail Address</label>

            <div class="col-md-6">
                <input id="email" type="text" class="form-control" name="email">
            </div>
        </div>

        <div class="form-group">
            <div class="col-md-6 col-md-offset-4">
                <button type="submit" class="btn btn-primary js-forgot-password">
                    Send Password Reset Link
                </button>
            </div>
        </div>
    <?php echo Form::close() ?>

@stop