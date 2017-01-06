/**
 * Created by admin1 on 26/12/16.
 */

$(function() {

    // ==== Submit with ajax form ====================

    $("form.ajax-form").on("submit", function () {

        var _this = $(this);

             _this.find('.js-submit').attr('disabled', true).text('Loading..');

            _this.ajaxSubmit({
                success: function (data) {

                    if(data.status == 'success')
                    {
                        if (data.redirect_url) {

                            window.location = data.redirect_url
                            return true;
                        }

                       // _this[0].reset();
                        _this.find('.js-error').removeClass('alert alert-danger');
                        _this.find('.js-error').addClass('alert alert-success').html(data.details).show();
                        _this.find('.js-submit').attr('disabled', false).text('Submit');
                    }



                    if (data.status == 'failure') {
                        _this.find('.js-submit').attr('disabled', false).text('Submit');

                        //var errors = $.parseJSON(data.details);
                        var errors = data.message;

                        var errorString = '';
                        $.each(errors, function (key, value) {
                            errorString += '<li>' + value + '</li>';
                        });
                        errorString = '<ul>' + errorString + '</ul>';
                        _this.find('.js-error').removeClass('alert alert-success');
                        _this.find('.js-error').addClass('alert alert-danger').html(errorString).show();
                    }

                },
                error: function (data) {

                    var errors = $.parseJSON(data.responseText);

                    var errorString = '';
                    $.each(errors.details, function (key, value) {
                        errorString += '<li>' + value + '</li>';
                    });
                    errorString = '<ul>' + errorString + '</ul>';
                    _this.find('.js-error').removeClass('alert alert-success');
                    _this.find('.js-error').addClass('alert alert-danger').html(errorString).show();
                    _this.find('.js-submit').attr('disabled', false).text('Submit');
                }

            });
            return false;

    })

    //===================Delete records from table=============

  // appyDeleteRecordsJs('.ajax-form');


    $('.js-confirm-delete').on('show.bs.modal', function(e) {
        $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
    });

    $(".js-fadeout-message").delay(2000).fadeOut('slow');

});
