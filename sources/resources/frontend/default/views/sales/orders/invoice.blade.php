<style>
    table{
        width: 100%;
        border: 1px solid #ddd;border-collapse: collapse;
        color: #000000;
    }

 th{ font-weight: bold; height: 27px;padding: 3px;}
    td{ border: 1px solid #ddd; height: 27px;padding: 3px; width: 50%;}

    a{ color: #000000;}
</style>


<p align="center">
    <a href="{{ url('/') }}" target="_blank">
        <img src="<?php echo asset('frontend/images/freeze/logo.png'); ?>" alt="logo" />
    </a></p>


<p align="center"><u><b>LIVING BEYOND - INVOICE</b></u></font></p>
<br>
<br>
<table class="table table-bordered table-responsive document transaction-detail">
    <tbody><tr>
        <td>INVOICE NO :</td>
        <td>LB/@if(!empty($order->invoice_no)){{ $order->invoice_no }}@endif</td>
    </tr>
    <tr><td>INVOICE DATE :</td>
        <td>{{date('d/m/Y'], strtotime($subscription->created_at))}}</td>
    </tr>
    <tr>
        <td>SUBSCRIPTION ID :</td>
        <td>@if(!empty($user->subscription_number)){{ $user->subscription_number }}@endif</td>
    </tr>
    <tr>
        <td>USER ID :</td>
        <td>
            <a href="mailto:@if(!empty($user->email)){{ $user->email }}@endif">@if(!empty($user->email)){{ $user->email }}@endif</a>
        </td>
    </tr>
    <tr>
        <td>SUBSCRIBER NAME :</td>
        <td>@if(!empty($user->name)){{ $user->name }}@endif</td>
    </tr>
    <tr>
        <td>SUBSCRIBER ADDRESS :</td>
        <td>
            <p>!empty($user->address)? {{ $user->address }} : {{ $details['BillingAddress'] }}
                !empty($user->city) ? {{ ', '.$user->city }} : {{ $details['BillingCity'] }}
                !empty($user->state) ? {{ ', '.$user->state }} : {{ $details['BillingState'] }}
                !empty($user->pin) ? {{ ', '.$user->pin }} : {{ $details['BillingPostalCode'] }}
                !empty($details['BillingCountry'])? {{ $details['BillingCountry'] }}: {{ '' }}
            </p>
        </td>
    </tr>
    <tr>
        <td>CELL NO :</td>
        <td>@if(!empty($user->mobile)){{ $user->mobile }}@endif</td>
    </tr>
    </tbody></table>
<br><br>
<table class="table table-bordered table-responsive document transaction-detail" >
    <tbody>
    <tr>
        <td><b>INVOICE DESCRIPTION</b></td>
        <td><b>TOTAL AMOUNT (INR)</b></td>
    </tr>
    <!--end tr--->

       <tr>
    <!--start tr----->

<td>

            <p>Subscription
                for ‘The Finclosure’ &amp; ‘Dox-E’ on </font><a href="http://www.livingbeyond.in">www.livingbeyond.in</a>
                for @if(!empty($subscription->duration_type)){{ $subscription->duration.' '.$duration_types[$subscription->duration_type] }}@endif</font></p>




            <p>ORDER REF NO – @if(!empty($order->order_id)){{ $order->order_id }}@endif </p>



            <p>SUBSCRIPTION TYPE – @if(!empty($order->description)){{ $order->description }}@endif</p>





            <p>SUBSCRIPTION
                EXPIRY DATE – {{date('d/m/Y', strtotime($subscription->expiring_at))}}</p>





            <p> PMT ID – @if(!empty($order->PaymentID)){{ $order->PaymentID }}@endif
            </p>




            <p>PMT MODE – ONLINE</p>


</td>
           <td>



        <p> @if(!empty($order->amount)){{ $order->amount }}@endif</p>
           </td>

       </tr>

    </tbody>
</table>


<br>
<br>

<p>
    TOTAL AMOUNT – INR @if(!empty($order->amount)){{ $order->amount }}@endif</font></p>

<br>
<p>Note:
    By subscribing to the above services, you have agreed to be bound by
    the Terms &amp; Conditions, as specified on <span><a href="{{route('tnc')}}">{{route('tnc')}}</a></span> governing the usage of Living Beyond Services.
</p>


<p align="center" style="margin-bottom: 0cm; line-height: 100%">(This
    is a system generated invoice)</p>
<div title="footer">
    <p align="center" style="margin-top: 1.17cm; margin-bottom: 0cm; line-height: 100%">
        <a href="{{route('home')}}">www.livingbeyond.in</a></p>
    <p align="center" style="margin-bottom: 0cm; line-height: 100%"><a href="mailto:communications@livingbeyond.in">communications@livingbeyond.in</a>
    </p>
    <p align="center" style="margin-bottom: 0cm; line-height: 100%">Finacumen
            Consultants P Ltd, New Delhi / CIN-U74140DL2013PTC255770</p>
</div>