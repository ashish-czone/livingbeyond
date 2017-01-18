{{--do not use Form::open because we don't want the hidden token field --}}
<form
        method="POST"
        action="{{ config('payment.europabank.mpiUrl') }}"
        accept-charset="UTF-8"
>
{{ Form::hidden('Orderid', $order->getPaymentOrderId()) }}
{{ Form::hidden('Amount', $order->getPaymentAmount()) }}
{{ Form::hidden('Description', $order->getPaymentDescription()) }}
</form>