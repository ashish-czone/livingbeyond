@extends('authentication::layouts.default')
@section('content')
<script>
    $(function() {

        $("form").on("submit", function () {

            $('.js-customer').attr('disabled', true).text('Loading..');

            $(this).ajaxSubmit({
                success: function (data) {

                    if (data.success) {

                        window.location = data.success.redirect_url
                    }

                    if(data.errors)
                    {
                        $('.js-customer').attr('disabled', false).text('Submit');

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


                }

            });
            return false;
        })

    });

    //# sourceURL=registration.php.js

</script>


                <h1><small>Add/Update Permission Group</small></h1>
                <div id="someDivToDisplayErrors" class="alert alert-danger" style="display: none; text-align: left;font-size: 13px;"></div>

                <br>
                <?php echo Form::open(['route' => array('permissionGroup.store',@$defaults['id']), 'id' => '']) ?>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="title" placeholder="Title *" type="text" value="<?php echo @$defaults['title']?>">

                </div>

                <button type="submit" class="btn btn-success js-customer">Submit</button>
                <?php echo Form::close() ?>



@stop
