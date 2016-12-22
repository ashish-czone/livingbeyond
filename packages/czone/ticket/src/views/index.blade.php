@extends('layouts.default')
@section('content')

    <script>
        $(function() {

            $("form").on("submit", function () {

                $('.js-login').attr('disabled', true).text('Loading..');

                $(this).ajaxSubmit({
                    success: function (data) {

                        if (data.status == 'success') {

                            $('#contact_us')[0].reset();
                            $('#someDivToDisplayErrors').removeClass('alert alert-danger');
                            $('#someDivToDisplayErrors').addClass('alert alert-success').html(data.message).show();
                            $('.js-login').attr('disabled', false).text('Submit');
                        }
                        if (data.status == 'error') {

                            $('.js-contact').attr('disabled', false).text('Submit');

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

                        var errors = $.parseJSON(data.responseText);

                        var errorString = '';
                        $.each(errors.details, function( key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString = '<ul>'+errorString+'</ul>';
                        $('#someDivToDisplayErrors').removeClass('alert alert-success');
                        $('#someDivToDisplayErrors').addClass('alert alert-danger').html(errorString).show();
                        $('.js-contact').attr('disabled', false).text('Submit');
                    }

                });
                return false;
            })

        });

        //# sourceURL=contactus.php.js

    </script>
                <h1><small>CONTACT US</small></h1>

                <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

                <br>
                <?php echo Form::open(['route' => 'ticket.store', 'id' => 'contact_us']) ?>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text">

                </div>

                <div class="form-group">
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text">

                </div>


                <div class="form-group">
                    <textarea class="form-control" cols="40" id="" name="message" placeholder="Message *" rows="10"></textarea>

                </div>

                <button type="submit" class="btn btn-success js-contact">Submit</button>
                <?php echo Form::close() ?>

@stop
