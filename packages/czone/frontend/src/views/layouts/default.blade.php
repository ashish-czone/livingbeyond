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

<?php echo view("frontend::elements.footer"); ?>

<script type="text/javascript" src="<?php echo asset('frontend/js/app.js');?>"></script>
@yield('script')

</body>
</html>
