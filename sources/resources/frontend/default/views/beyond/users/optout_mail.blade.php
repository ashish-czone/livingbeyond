<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

    <style type="text/css" rel="stylesheet" media="all">
        /* Media Queries */
        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }
    </style>
</head>

<?php

$style = [
    /* Layout ------------------------------ */

    'body' => 'margin: 0; padding: 0; width: 100%; background-color: #F2F4F6;',
    'email-wrapper' => 'width: 100%; margin: 0; padding: 0; background-color: #F2F4F6;',

    /* Masthead ----------------------- */

    'email-masthead' => 'padding: 25px 0; text-align: center;',
    'email-masthead_name' => 'font-size: 16px; font-weight: bold; color: #2F3133; text-decoration: none; text-shadow: 0 1px 0 white;',

    'email-body' => 'width: 100%; margin: 0; padding: 0; border-top: 1px solid #EDEFF2; border-bottom: 1px solid #EDEFF2; background-color: #FFF;',
    'email-body_inner' => 'width: auto; max-width: 570px; margin: 0 auto; padding: 0;',
    'email-body_cell' => 'padding: 35px;',

    'email-footer' => 'width: auto; max-width: 570px; margin: 0 auto; padding: 0; text-align: center;',
    'email-footer_cell' => 'color: #AEAEAE; padding: 35px; text-align: center;',

    /* Body ------------------------------ */

    'body_action' => 'width: 100%; margin: 30px auto; padding: 0; text-align: center;',
    'body_sub' => 'margin-top: 25px; padding-top: 25px; border-top: 1px solid #EDEFF2;',

    /* Type ------------------------------ */

    'anchor' => 'color: #3869D4;',
    'header-1' => 'margin-top: 0; color: #2F3133; font-size: 19px; font-weight: bold; text-align: left;',
    'paragraph' => 'margin-top: 0; color: #74787E; font-size: 16px; line-height: 1.5em;',
    'paragraph-sub' => 'margin-top: 0; color: #74787E; font-size: 12px; line-height: 1.5em;',
    'paragraph-center' => 'text-align: center;',

    /* Buttons ------------------------------ */

    'button' => 'display: block; display: inline-block; width: 200px; min-height: 20px; padding: 10px;
                 background-color: #3869D4; border-radius: 3px; color: #ffffff; font-size: 15px; line-height: 25px;
                 text-align: center; text-decoration: none; -webkit-text-size-adjust: none;',

    'button--green' => 'background-color: #22BC66;',
    'button--red' => 'background-color: #dc4d2f;',
    'button--blue' => 'background-color: #3869D4;',
];
?>

<?php $fontFamily = 'font-family: Arial, \'Helvetica Neue\', Helvetica, sans-serif;'; ?>

<body style="{{ $style['body'] }}">
<table width="100%" cellpadding="0" cellspacing="0">
    <tr>
        <td style="{{ $style['email-wrapper'] }}" align="center">
            <table width="100%" cellpadding="0" cellspacing="0">
                <!-- Logo -->
                <tr>
                    <td style="{{ $style['email-masthead'] }}">
                        <a style="{{ $fontFamily }} {{ $style['email-masthead_name'] }}" href="{{ url('/') }}" target="_blank">
                            <img src="<?php echo asset('frontend/images/freeze/logo.png'); ?>" alt="logo" />
                            {{-- config('app.name') --}}
                        </a>
                    </td>
                </tr>

                <!-- Email Body -->
                <tr>
                    <td style="{{ $style['email-body'] }}" width="100%">
                        <table style="{{ $style['email-body_inner'] }}" align="center" width="570" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="{{ $fontFamily }} {{ $style['email-body_cell'] }}">

                                    <p style="{{ $style['paragraph'] }}">HELLO @if(!empty($user->name)){{$user->name}}@endif</p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>
                                    <p style="{{ $style['paragraph'] }}">GREETINGS FROM
                                        LIVING BEYOND!</p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>
                                    <p style="{{ $style['paragraph'] }}">You have chosen to
                                        opt out of your Living Beyond subscription.
                                    </p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>
                                    <p style="{{ $style['paragraph'] }}">Therefore your
                                        Subscription Number @if(!empty($user->subscription_number)){{$user->subscription_number}}@endif. has been deactivated with immediate
                                        effect, following which you will not be able access your account
                                        or any of the information stored therein now.
                                    </p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>
                                    <p style="{{ $style['paragraph'] }}">Also, there will not
                                        be any refund towards unexpired subscription period, as was
                                        informed to you and agreed by you during opt-out.</p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>
                                    <p style="{{ $style['paragraph'] }}">In case you have
                                        accidentally opted out and want to subscribe again, please click
                                        on the following link to Renew your subscription now</p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>
                                    <p style="{{ $style['paragraph'] }}"><a href="{{route('subscriptions.createorrenew')}}">{{route('subscriptions.createorrenew')}}</a></p>
                                    <p style="{{ $style['paragraph'] }}"><br>
                                    </p>

                                    <p style="{{ $style['paragraph'] }}">Or you may paste the above link in your web browser and proceed</p>

                                    <!-- Action Button -->
                                    @if (isset($actionText))
                                    <table style="{{ $style['body_action'] }}" align="center" width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td align="center">
                                                <?php
                                                switch ($level) {
                                                    case 'success':
                                                        $actionColor = 'button--green';
                                                        break;
                                                    case 'error':
                                                        $actionColor = 'button--red';
                                                        break;
                                                    default:
                                                        $actionColor = 'button--blue';
                                                }
                                                ?>

                                                <a href="{{ $actionUrl }}"
                                                   style="{{ $fontFamily }} {{ $style['button'] }} {{ $style[$actionColor] }}"
                                                   class="button"
                                                   target="_blank">
                                                    {{ $actionText }}
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                    @endif

                                    <!-- Salutation -->
                                    <p style="{{ $style['paragraph'] }}">
                                        Regards,<br>TEAM LIVING BEYOND
                                    </p>

                                    <!-- Sub Copy -->
                                    @if (isset($actionText))
                                    <table style="{{ $style['body_sub'] }}">
                                        <tr>
                                            <td style="{{ $fontFamily }}">
                                                <p style="{{ $style['paragraph-sub'] }}">
                                                    If you’re having trouble clicking the "{{ $actionText }}" button,
                                                    copy and paste the URL below into your web browser:
                                                </p>

                                                <p style="{{ $style['paragraph-sub'] }}">
                                                    <a style="{{ $style['anchor'] }}" href="{{ $actionUrl }}" target="_blank">
                                                        {{ $actionUrl }}
                                                    </a>
                                                </p>
                                            </td>
                                        </tr>
                                    </table>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td>
                        <table style="{{ $style['email-footer'] }}" align="center" width="570" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="{{ $fontFamily }} {{ $style['email-footer_cell'] }}">
                                    <p style="{{ $style['paragraph-sub'] }}">
                                        &copy; {{ date('Y') }}
                                        <a style="{{ $style['anchor'] }}" href="{{ url('/') }}" target="_blank">{{ config('app.name') }}</a>.
                                        All rights reserved.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
