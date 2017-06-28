@extends('theme.layouts.inner_layout')
@section('content')
<H1>this is confirmation</H1>
@php $payment=session('payment'); @endphp
<table class="table table-bordered table-responsive document">
    <tr>
        <th>Transaction ID</th>
        <td>{{ $payment['TransactionID'] }}
        </td>
    </tr>

    <tr>
        <th>Payment Status</th>
        <td>{{ $payment['paymentStatus'] }}
        </td>
    </tr>
    <tr>
        <th>Response Message</th>
        <td>
            {{ $payment['ResponseMessage'] }}
        </td>
    </tr>
</table>
@php $payment=session(['payment'=>NULL]); @endphp
@stop