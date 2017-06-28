@extends('theme.layouts.inner_layout')
@section('content')
<div class="row" style="margin: 0 auto;width: 70%;">
    @php $payment=session('payment'); @endphp
    <section id="login">
        <table style="margin-top: 170px" class="table table-bordered table-responsive document">
            <tr>
                <th class="active">Transaction ID</th>
                <td data-title="Transaction ID" class="vert-align">{{ $payment['TransactionID'] }}
                </td>
            </tr>

            <tr>
                <th class="active">Payment Status</th>
                <td data-title="Payment Status" class="vert-align">{{ $payment['paymentStatus'] }}
                </td>
            </tr>
            <tr>
                <th class="active">Response Message</th>
                <td data-title="Response Message" class="vert-align">
                    {{ $payment['ResponseMessage'] }}
                </td>
            </tr>

            <tr>
                <th class="active"></th>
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
    </section>
</div>
@stop