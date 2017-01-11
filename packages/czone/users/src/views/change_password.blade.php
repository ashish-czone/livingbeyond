@extends('frontend::layouts.default')
@section('content')
<script>
    $(function() {

        $("form").on("submit", function () {

            $('.js-change-password').attr('disabled', true).text('Loading..');

            $(this).ajaxSubmit({
                success: function (data) {

                    if (data.status == 'success') {

                        $('#changePassword')[0].reset();
                        $('#someDivToDisplayErrors').removeClass('alert alert-danger');
                        $('#someDivToDisplayErrors').addClass('alert alert-success').html(data.details).show();
                        $('.js-change-password').text('Change Password');
                    }
                    if (data.status == 'error') {

                        $('.js-change-password').attr('disabled', false).text('Change Password');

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

                    $('.js-change-password').attr('disabled', false).text('Change Password');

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

    <h1><small>CHNAGE PASSWORD</small></h1>
    <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>
    <?php echo Form::open(['route' => 'changePassword', 'id' => 'changePassword', 'class' => 'form-horizontal']) ?>
    <div class="form-group">
        <label for="email" class="col-md-4 control-label">Current Password</label>

        <div class="col-md-6">
            <input  type="password" class="form-control" name="current_password" value="" >

        </div>
    </div>


<div class="form-group">
            <label for="password" class="col-md-4 control-label">New Password</label>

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
                <button type="submit" class="btn btn-primary js-change-password">
                    Change Password
                </button>
            </div>
        </div>
    <?php echo Form::close() ?>

@stop