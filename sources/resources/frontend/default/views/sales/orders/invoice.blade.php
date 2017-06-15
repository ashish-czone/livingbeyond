<h1><small>Invoice</small></h1>

<p align="center" style="margin-bottom: 0cm; line-height: 100%">LIVING
    <a style="{{ $fontFamily }} {{ $style['email-masthead_name'] }}" href="{{ url('/') }}" target="_blank">
        <img src="<?php echo asset('frontend/images/freeze/logo.png'); ?>" alt="logo" />
    </a></p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p align="center" style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p align="center" style="margin-bottom: 0cm; line-height: 100%"><font color="#000000"><u><b>LIVING
                BEYOND - INVOICE</b></u></font></p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<table class="table table-bordered table-responsive document transaction-detail">
    <colgroup><col width="159">
        <col width="303">
    </colgroup><tbody><tr valign="top">
        <td width="159" height="2" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">INVOICE NO :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">LB/XXXX</font></p>
        </td>
    </tr>
    <tr valign="top">
        <td width="159" height="3" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">INVOICE DATE :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">{{date('d/m/Y', strtotime($subscription->created_at))}}</font></p>
        </td>
    </tr>
    <tr valign="top">
        <td width="159" height="3" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">SUBSCRIPTION ID :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">@if(!empty($user->subscription_number)){{ $user->subscription_number }}@endif</font></p>
        </td>
    </tr>
    <tr valign="top">
        <td width="159" height="3" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">USER ID :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><a href="mailto:@if(!empty($user->email)){{ $user->email }}@endif">@if(!empty($user->email)){{ $user->email }}@endif</a></p>
        </td>
    </tr>
    <tr valign="top">
        <td width="159" height="3" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">SUBSCRIBER NAME :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p>@if(!empty($user->name)){{ $user->name }}@endif
            </p>
        </td>
    </tr>
    <tr valign="top">
        <td width="159" height="3" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">SUBSCRIBER ADDRESS :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p>@if(!empty($user->address)){{ $user->address }}@endif
                @if(!empty($user->city)){{ ', '.$user->city }}@endif
                @if(!empty($user->state)){{ ', '.$user->state }}@endif
                @if(!empty($user->pin)){{ ', '.$user->pin }}@endif
            </p>
        </td>
    </tr>
    <tr valign="top">
        <td width="159" height="2" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p><font color="#000000">CELL NO :</font></p>
        </td>
        <td width="303" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p>@if(!empty($user->mobile)){{ $user->mobile }}@endif
            </p>
        </td>
    </tr>
    </tbody></table>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<table width="623" cellpadding="7" cellspacing="0">
    <colgroup><col width="477">
        <col width="117">
    </colgroup><tbody><tr valign="top">
        <td width="477" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p align="center"><font color="#000000"><b>INVOICE DESCRIPTION</b></font></p>
        </td>
        <td width="117" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p align="center"><font color="#000000"><b>TOTAL AMOUNT (INR)</b></font></p>
        </td>
    </tr>
    <tr valign="top">
        <td width="477" height="125" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p style="margin-bottom: 0cm"><br>
            </p>
            <p style="margin-bottom: 0cm"><font color="#000000">Subscription
                    for ‘The Finclosure’ &amp; ‘Dox-E’ on </font><a href="http://www.livingbeyond.in">www.livingbeyond.in</a><font color="#000000">
                    for @if(!empty($subscription->duration_type)){{ $durationTypes[$subscription->duration_type] }}@endif</font></p>
            <p style="margin-bottom: 0cm"><br>
            </p>
            <p style="margin-bottom: 0cm"><font color="#000000">ORDER REF NO – @if(!empty($order->order_id)){{ $order->order_id }}@endif
                </font>
            </p>
            <p style="margin-bottom: 0cm"><font color="#000000">SUBSCRIPTION
                    TYPE – @if(!empty($order->description)){{ $order->description }}@endif</font></p>
            <p style="margin-bottom: 0cm"><font color="#000000">SUBSCRIPTION
                    EXPIRY DATE – {{date('d/m/Y', strtotime($subscription->expiring_at))}}</font></p>
            <p style="margin-bottom: 0cm"><font color="#000000">PMT ID – @if(!empty($order->PaymentID)){{ $order->PaymentID }}@endif</font>
            </p>
            <p style="margin-bottom: 0cm"><font color="#000000">PMT MODE – ONLINE</font></p>
            <p style="margin-bottom: 0cm"><br>
            </p>
            <p><br>
            </p>
        </td>
        <td width="117" style="border: 1px solid #00000a; padding-top: 0cm; padding-bottom: 0cm; padding-left: 0.2cm; padding-right: 0.19cm">
            <p align="center" style="margin-bottom: 0cm"><br>
            </p>
            <p align="center"><font color="#000000">@if(!empty($order->amount)){{ $order->amount }}@endif</font></p>
        </td>
    </tr>
    </tbody></table>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><font color="#000000">TOTAL
        AMOUNT – INR @if(!empty($order->amount)){{ $order->amount }}@endif</font></p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p align="justify" style="margin-bottom: 0cm; line-height: 100%">Note:
    By subscribing to the above services, you have agreed to be bound by
    the Terms &amp; Conditions, as specified on <span style="background: #ffff00"><a href="{{route('tnc')}}">{{route('tnc')}}</a></span> governing the usage of Living Beyond Services.
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%">
    <br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
</p>
<p style="margin-bottom: 0cm; line-height: 100%"><br>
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