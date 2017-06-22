<style>
    table{
        width: 100%;
        border: 1px solid #ddd;border-collapse: collapse;
        color: #000000;
    }

 th{ font-weight: bold; height: 20px;padding: 4px;border: 1px solid #ddd;width: 50%;}
    td{ border: 1px solid #ddd; height:20px;padding: 4px; width: 50%;}

    a{ color: #000000;}

    .sub-invoice{ margin-bottom: 5px;width: 50%;}
</style>


<div align="center" style="margin-top: 0px;">
    <a href="{{ url('/') }}" target="_blank">
        <img src="<?php echo asset('frontend/images/freeze/logo.png'); ?>" width="200" alt="logo" />
    </a></div>

<div align="center"><u><b style="font-size:14px;">LIVING BEYOND - INVOICE</b></u></font></div>
<br>
<br>
<table>
    <tbody>
    <tr>
        <td>INVOICE NO :</td>
        <td>LB/@if(!empty($order->invoice_no)){{ $order->invoice_no }}@endif</td>
    </tr>
    <tr><td>INVOICE DATE :</td>
        <td>{{date('d/m/Y', strtotime($subscription->created_at))}}</td>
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
           @if(!empty($user->address)){{ $user->address }}@endif
                @if(!empty($user->city)){{ ', '.$user->city }}@endif
                @if(!empty($user->state)){{ ', '.$user->state }}@endif
                @if(!empty($user->pin)){{ ', '.$user->pin }}@endif
        </td>
    </tr>
    <tr>
        <td>CELL NO :</td>
        <td>@if(!empty($user->mobile)){{ $user->mobile }}@endif</td>
    </tr>
    </tbody>
</table>
<br>

<table style="width: 100%;">
    <tbody>

    <tr>
        <th>
       INVOICE DESCRIPTION
        </th>
        <th>
       TOTAL AMOUNT (INR)
        </th>
    </tr>
    <!--end tr--->

       <tr>
    <!--start tr----->

           <td style="width: 85%;">

                    <p>Subscription
                        for ‘The Finclosure’ &amp; ‘Dox-E’ on <a href="http://www.livingbeyond.in">www.livingbeyond.in</a>
                        for @if(!empty($subscription->duration_type)){{ $subscription->duration.' '.$duration_types[$subscription->duration_type] }}@endif
                    </p>

                    <p>ORDER REF NO – @if(!empty($order->order_id)){{ $order->order_id }}@endif </p>

                    <p>SUBSCRIPTION TYPE – @if(!empty($order->description)){{ $order->description }}@endif</p>

                    <p>SUBSCRIPTION EXPIRY DATE – {{date('d/m/Y', strtotime($subscription->expiring_at))}}</p>

                    <p> PMT ID – @if(!empty($order->PaymentID)){{ $order->PaymentID }}@endif</p>

                    <p>PMT MODE – ONLINE</p>

          </td>

           <td style="width: 15%;">
          <p align="center"> @if(!empty($order->amount)){{ $order->amount }}@endif</p>
           </td>

       </tr>

    </tbody>
</table>
<br>
<p>
    TOTAL AMOUNT – INR @if(!empty($order->amount)){{ $order->amount }}@endif</font></p>

<p>Note:
    By subscribing to the above services, you have agreed to be bound by
    the Terms &amp; Conditions, as specified on <span><a href="{{route('tnc')}}">{{route('tnc')}}</a></span> governing the usage of Living Beyond Services.
</p>

<p align="center">(This
    is a system generated invoice)</p>
<br>

<div title="footer">
    <div align="center" style="margin-bottom:8px;">
        <a href="{{route('home')}}">www.livingbeyond.in</a></div>
    <div align="center" style="margin-bottom:8px;> <a href="mailto:communications@livingbeyond.in">communications@livingbeyond.in</a>
    </div>
    <div align="center" style="margin-bottom:8px;">Finacumen
            Consultants P Ltd, New Delhi / CIN-U74140DL2013PTC255770</div>
</div>

