@extends('theme.layouts.inner_layout')
@section('content')
<H1>this is confirmation</H1>

<table class="table table-bordered table-responsive document">
    <tr>
        <th>Transaction ID</th>
        <td>{{ session('TransactionID') }}
        @php session(['TransactionID'=>NULL])  @endphp
        </td>
    </tr>

    <tr>
        <th>Payment Status</th>
        <td>{{ session('paymentStatus') }}
            @php session(['paymentStatus'=>NULL])  @endphp
        </td>
    </tr>
    <tr>
        <th>Response Message</th>
        <td>
            {{ session('ResponseMessage') }}
            @php session(['ResponseMessage'=>NULL])  @endphp

        </td>
    </tr>
</table>

@stop