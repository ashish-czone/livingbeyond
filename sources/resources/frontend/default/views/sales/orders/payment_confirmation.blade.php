@extends('theme.layouts.inner_layout')
@section('content')
<div class="row" style="margin: 0 auto;width: 70%;">
    @php $payment=session('payment'); @endphp
    @if(!empty($payment))
    @php session(['payment'=>NULL]); @endphp
    <section id="login">
        <table style="margin-top: 170px" class="table table-bordered table-responsive document">
            <tr>
                <th>Transaction ID</th>
                <td data-title="Transaction ID" class="vert-align">{{ $payment['TransactionID'] }}
                </td>
            </tr>
            <tr>
                <th>Payment Status</th>
                <td data-title="Payment Status" class="vert-align">{{ $payment['paymentStatus'] }}
                </td>
            </tr>
            <tr>
                <th>Amount</th>
                <td data-title="Amount" class="vert-align">{{ $payment['Amount'] }}
                </td>
            </tr>
            <tr>
                <th>Response Message</th>
                <td data-title="Response Message" class="vert-align">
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

    </section>
    @else
    @section('script')
    <script>

        window.location.href="{{route('myProfile')}}"
    </script>

    @endsection
    @endif
</div>
@stop
