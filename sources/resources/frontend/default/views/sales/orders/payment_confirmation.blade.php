@extends('theme.layouts.inner_layout')
@section('content')
    @php $payment=session('payment'); @endphp
    @if(!empty($payment))
    @php session(['payment'=>NULL]); @endphp
    <section id="login">
        <div class="row" style="margin: 0 auto;width: 70%;">
        <table style="margin-top: 170px" class="table table-bordered table-responsive my-profile-table">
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
                <th>Amount</th>
                <td>{{ $payment['Amount'] }}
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
        </div>
    </section>
    @else
    @section('script')
    <script>

        window.location.href="{{route('myProfile')}}"
    </script>

    @endsection
    @endif
@stop
