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
{{--do not use Form::open because we don't want the hidden token field --}}
<form method="POST" action="{{ route('payment.url') }}" accept-charset="UTF-8" class="form-horizontal">

{{ Form::hidden('Orderid', $order->getOrderId()) }}
{{ Form::hidden('Amount', $order->getAmount()) }}
{{ Form::hidden('Description', $order->getDescription()) }}
{{ Form::hidden('Redirecturl', route('payment.redirectUrl')) }}

{{ Form::button('Submit', ["type"=>"submit", "class"=> 'btn btn-default']) }}
</form>
                        </div>
                </div>
        </section>

@stop