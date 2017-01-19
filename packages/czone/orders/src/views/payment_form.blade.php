@extends('frontend::layouts.default')
@section('content')
{{--do not use Form::open because we don't want the hidden token field --}}
<form
        method="POST"
        action="{{ config('payment.europabank.mpiUrl') }}"
        accept-charset="UTF-8"
>
{{ Form::hidden('Orderid', $order->getOrderId()) }}
{{ Form::hidden('Amount', $order->getAmount()) }}
{{ Form::hidden('Description', $order->getDescription()) }}

{{ Form::button('Submit', ["type"=>"submit", "class"=> 'btn btn-primary btn-block btn-flat js-submit']) }}
</form>

@stop