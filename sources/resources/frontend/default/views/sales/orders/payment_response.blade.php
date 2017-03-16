@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">

        <div class="row" id="subscription-grid">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

    <h1><small>Payment</small></h1>

    <?php if($response['success']){ ?>
    <p>Congratulations, your subscription has been activated.</p>
        <p>Please fill details <a href="{!! route('user.index') !!}">Here</a></p>
    <?php } else { ?>
    <p>There was some error in payment.</p>
    <p>Error Code : {{ $response['message'] }}</p>

    <?php } ?>
            </div>
        </div>
    </section>
@stop