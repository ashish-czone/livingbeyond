<style>
    table{
        width: 100%;
        border: 1px solid #ddd;border-collapse: collapse;
        color: #000000;
    }

 th{ font-weight: bold; height: 50px;padding: 10px;}
    td{ border: 1px solid #ddd; height: 40px;padding: 10px; width: 50%;}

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
        <td>
            <p>INVOICE NO :</p>
        </td>
        <td>
            <p>LB/@if(!empty($order->invoice_no)){{ $order->invoice_no }}@endif </p>
        </td>
    </tr>
    <tr>
        <td>
            <p>INVOICE DATE :</p>
        </td>
        <td>
            <p>{{date('d/m/Y', strtotime($subscription->created_at))}}</p>
        </td>
    </tr>
    <tr>
        <td>
            <p>SUBSCRIPTION ID :</p>
        </td>
        <td>
            <p>@if(!empty($user->subscription_number)){{ $user->subscription_number }}@endif</p>
        </td>
    </tr>
    <tr>
        <td>
            <p>USER ID :</p>
        </td>
        <td>
            <p><a href="mailto:@if(!empty($user->email)){{ $user->email }}@endif">@if(!empty($user->email)){{ $user->email }}@endif</a></p>
        </td>
    </tr>
    <tr>
        <td>
            <p>SUBSCRIBER NAME :</p>
        </td>
        <td>
            <p>@if(!empty($user->name)){{ $user->name }}@endif
            </p>
        </td>
    </tr>
    <tr>
        <td>
            <p>SUBSCRIBER ADDRESS :</p>
        </td>
        <td>
            <p>@if(!empty($user->address)){{ $user->address }}@endif
                @if(!empty($user->city)){{ ', '.$user->city }}@endif
                @if(!empty($user->state)){{ ', '.$user->state }}@endif
                @if(!empty($user->pin)){{ ', '.$user->pin }}@endif
            </p>
        </td>
    </tr>
    <tr>
        <td>
            <p>CELL NO :</p>
        </td>
        <td>
            <p>@if(!empty($user->mobile)){{ $user->mobile }}@endif
            </p>
        </td>
    </tr>
    </tbody></table>
<br><br>
<table class="table table-bordered table-responsive document transaction-detail" >
    <tbody>
    <tr>
        <td>
            <p><b>INVOICE DESCRIPTION</b></p>
        </td>
        <td>
            <p><b>TOTAL AMOUNT (INR)</b></p>
        </td>
    </tr>
    <!--end tr--->

       <tr>
    <!--start tr----->

<td>

            <p>Subscription
                for ‘The Finclosure’ &amp; ‘Dox-E’ on </font><a href="http://www.livingbeyond.in">www.livingbeyond.in</a>
                for @if(!empty($subscription->duration_type)){{ $subscription->duration.' '.$duration_types[$subscription->duration_type] }}@endif</font></p>




            <p >ORDER REF NO – @if(!empty($order->order_id)){{ $order->order_id }}@endif

            </p>



            <p>SUBSCRIPTION
                TYPE – @if(!empty($order->description)){{ $order->description }}@endif</p>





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
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>

<p align="center" style="margin-bottom: 0cm; line-height: 100%">(This
    is a system generated invoice)</p>
<div title="footer">
    <p align="center" style="margin-top: 1.17cm; margin-bottom: 0cm; line-height: 100%">
        <a href="{{route('home')}}">www.livingbeyond.in</a></p>
    <p align="center" style="margin-bottom: 0cm; line-height: 100%"><a href="mailto:communications@livingbeyond.in">communications@livingbeyond.in</a><font color="#000000">
        </font>
    </p>
    <p align="center" style="margin-bottom: 0cm; line-height: 100%"><font color="#000000">Finacumen
            Consultants P Ltd, New Delhi / CIN-U74140DL2013PTC255770</font></p>
</div>