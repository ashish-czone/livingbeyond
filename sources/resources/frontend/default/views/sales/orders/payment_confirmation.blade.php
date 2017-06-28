@extends('theme.layouts.inner_layout')
@section('content')
<div class="row">
    @php $payment=session('payment'); @endphp
    <table style="margin-top: 30px" class="table table-bordered table-responsive document">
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

        <tr>
            <th></th>
            @if($payment['paymentStatus']=='SUCCESS')
            <td>
                <a href="{{route('user.index')}}" class="btn btn-default">OK</a>
            </td>
            @else
            <td>
                <a href="{{route('myProfile')}}" class="btn btn-default">My Profile</a>
            </td>
            @endif
        </tr>
    </table>
    @php $payment=session(['payment'=>NULL]); @endphp
</div>
@stop