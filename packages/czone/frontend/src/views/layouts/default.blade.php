<!doctype html>
<html xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Livingbeyond</title>

    <!-- SET: FAVICON -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.ico">
    <!-- END: FAVICON -->
    <link rel="stylesheet" href="<?php echo asset('frontend/css/app.css');?>">
    <!--<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.js"></script>
    <script src="http://malsup.github.com/jquery.form.js"></script>-->

    <script>
        window.Laravel = <?php echo json_encode([
                'csrfToken' => csrf_token(),
        ]); ?>
    </script>

</head>

<body>


<?php echo view("frontend::elements.header"); ?>
        <!-- =============================================== -->


                @yield('content')



<script type="text/javascript" src="<?php echo asset('frontend/js/app.js');?>"></script>
@yield('script')

<script>
    new Vue({
        el: '#header-menu',
        data: {
            logoutUrl: '{!! route("logout") !!}',
            // array to hold form errors
            errors: [],
        },
        methods: {
            logout: function () {
                this.$http.post(this.url).then( (response) => {
                    if(response.body.success){
                        location.href = response.body.redirectUrl;
                    }else{
                        this.$set(this, 'errors', response.data);
                    }

                }, (response) => {
                    // error callback
                    this.$set(this, 'errors', response.body.message);
                })
            }
        }
    })


</script>
</body>
</html>
