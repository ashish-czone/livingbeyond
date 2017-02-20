<!DOCTYPE html>
<html>
<head>
    <title>Czone Timezones</title>
    <link href="<?php echo asset('css/bootstrap.min.css');?>" rel="stylesheet" type="text/css" media="all">
    <script type="text/javascript" src="<?php echo asset('js/jquery-1.9.1.min.js');?>"></script>
    <script type="text/javascript" src="<?php echo asset('js/jquery.form.js');?>"></script>
    <style>

        .well {
            -webkit-box-shadow: none;
            box-shadow: none;
        }
        .well {
            min-height: 20px;
            padding: 19px;
            margin-bottom: 20px;
            background-color: #ecf0f1;
            border: 1px solid transparent;
            border-radius: 4px;
            -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,0.05);
            box-shadow: inset 0 1px 1px rgba(0,0,0,0.05);
        }
        .btn {
            border-width: 2px;
        }
        .btn-default {
            color: #ffffff;
            background-color: #95a5a6;
            border-color: #95a5a6;
        }
        .btn {
            display: inline-block;
            margin-bottom: 0;
            font-weight: normal;
            text-align: center;
            vertical-align: middle;
            -ms-touch-action: manipulation;
            touch-action: manipulation;
            cursor: pointer;
            background-image: none;
            border: 1px solid transparent;
            white-space: nowrap;
            padding: 10px 15px;
            font-size: 15px;
            line-height: 1.42857143;
            border-radius: 4px;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }

    </style>

    <script>
        $(function() {

            $("form").on("submit", function () {

                $('.js-login').attr('disabled', true).text('Loading..');

                $(this).ajaxSubmit({
                    success: function (data) {

                        if (data.success) {

                            $('#contact_us')[0].reset();
                            $('#someDivToDisplayErrors').removeClass('alert alert-danger');
                            $('#someDivToDisplayErrors').addClass('alert alert-success').html(data.success.message).show();
                            $('.js-login').text('Submit');
                        }

                        if(data.errors)
                        {
                            $('.js-login').attr('disabled', false).text('Submit');

                            //  var errors = $.parseJSON(data.errors);

                            var errorString = '';
                            $.each(data.errors, function( key, value) {
                                errorString += '<li>' + value + '</li>';
                            });
                            errorString = '<ul>'+errorString+'</ul>';
                            $('#someDivToDisplayErrors').html(errorString).show();
                        }
                    },
                    error: function(data){

                        $('.js-login').attr('disabled', false).text('Submit');

                        var errors = $.parseJSON(data.responseText);

                        var errorString = '';
                        $.each(errors.errors, function( key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString = '<ul>'+errorString+'</ul>';
                        $('#someDivToDisplayErrors').html(errorString).show();
                    }

                });
                return false;
            })

        });

        //# sourceURL=contactus.php.js

    </script>
</head>

<body>

<div class="container"> <div class="row">
        <div class="col-md-6 col-md-offset-3">


            <div class="well text-center">
                <h1><small>CONTACT US</small></h1>
                <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

                <br>
                <?php echo Form::open(['route' => 'contact.store', 'id' => 'contact_us']) ?>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text">

                </div>

                <div class="form-group">
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text">

                </div>


                <div class="form-group">
                    <textarea class="form-control" cols="40" id="" name="message" placeholder="Message *" rows="10"></textarea>

                </div>

                <button type="submit" class="btn btn-success js-login">Submit</button>
                <?php echo Form::close() ?>

            </div>
        </div>


    </div>
</div>
</body>
</html><!DOCTYPE html>
