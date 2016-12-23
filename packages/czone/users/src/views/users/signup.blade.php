@extends('layouts.default')
@section('content')
<script>
    $(function() {

        $("form").on("submit", function () {

            $('.js-registration').attr('disabled', true).text('Loading..');

            $(this).ajaxSubmit({
                success: function (data) {

                    if (data.status == 'success') {

                        window.location = data.redirect_url
                    }
                    if (data.status == 'error') {

                        $('.js-registration').attr('disabled', false).text('Sign Up');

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

                    $('.js-registration').attr('disabled', false).text('Sign Up');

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

    //# sourceURL=registration.php.js

</script>


                <h1><small>USER REGISTRATION</small></h1>
                <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

                <br>
                <?php echo Form::open(['route' => 'registration.store', 'id' => 'registration']) ?>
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

                <button type="submit" class="btn btn-success js-registration">Submit</button>
                <?php echo Form::close() ?>



@stop
