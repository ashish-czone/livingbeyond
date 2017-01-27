/**
 * Created by admin1 on 28/12/16.
 */

$(function () {

    appyRoleJs('.ajax-form');


    function appyRoleJs(elem) {

        var _this = $(elem)

        _this.find(".Collapsable").click(function () {

            $(this).parent().children().toggle();
            $(this).toggle();

        });

        /*    $('.ulClass').click(function(){
         $(this).children().toggle();
         });*/


        _this.find(".check").click(function () {

            $(this).closest('li').find(':checkbox').attr('checked', this.checked);

        });

        ///==================== Get Permissions ==================

        _this.find('.js-role').on('change', function (e) {

            var _that = $(this);
            var role_id = _that.val();
            var url = _that.attr('data-url')+'?role_id='+role_id;

            $.ajax({
                url: url,
                type: 'get',
                success: function (data) {

                    _this.find('.js-permissions').html(data);
                    appyRoleJs(_this);

                }
            });

        })


    }

    $('.delete-authorization').click(function(){
        if(confirm('Are U sure Delete')){
            var url = $(this).data('url');
            $.ajax({
                url: url,
                type: 'get',
                success: function (data) {
                    if(data.status == 'success')
                    {
                        window.location = data.redirect_url
                        return true;
                    }else if (data.failure == 'error') {

                    }
                }
            });
        }
    })


})
