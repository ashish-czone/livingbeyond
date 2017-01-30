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
<div class="container cont">
    <div class="center_wraper">

       <h3 class="heading">forgot password</h3>
         <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

          <br>
             <?php echo Form::open(['route' => 'user.forgotPassword', 'id' => 'forgot_password', 'class' => 'form-horizontal']) ?>

       <div class="input-group">
            <div class="input-group-addon">
                <span class="glyphicon glyphicon-envelope"></span>

            </div>

                <input id="email" type="text" class="form-control" name="email" placeholder="Enter your email *">

        </div>



                <button type="submit" class="btn btn-default btn-block">
                     Reset Password
                </button>

     <?php echo Form::close() ?>
    </div>
</div>
@stop