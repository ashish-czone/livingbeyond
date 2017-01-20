@extends('frontend::layouts.default')
@section('content')
        <h1><small>Payment</small></h1>
{{--do not use Form::open because we don't want the hidden token field --}}
<form method="POST" action="{{ route('payment.url') }}" accept-charset="UTF-8">

{{ Form::hidden('Orderid', $order->getOrderId()) }}
{{ Form::hidden('Amount', $order->getAmount()) }}
{{ Form::hidden('Description', $order->getDescription()) }}
{{ Form::hidden('Redirecturl', route('payment.redirectUrl')) }}

{{ Form::button('Submit', ["type"=>"submit", "class"=> 'btn btn-primary btn-block btn-flat js-submit']) }}
</form>

@stop