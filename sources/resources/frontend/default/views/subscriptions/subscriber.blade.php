@extends('theme.layouts.inner_layout')
@section('content')
<template id="subscriber-template">
    <div class="row subscription-details">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9">
            <section class="form-heading">
                <h4 class="text-center">Subscription Details</h4>
            </section>
            <table class="table table-bordered table-responsive">
                <tr>
                    <td>
                        Subscription ID :
                    </td>
                    <td>
                        @{{ subscriber.subscription_id }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Subscription Type :
                    </td>
                    <td>
                        @{{ subscriber.title }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Activation Date :
                    </td>
                    <td>
                        @{{ convertToSiteDateFormat(subscriber.starting_from) }}
                    </td>
                </tr>

                <tr>
                    <td>
                        Expiring Date :
                    </td>
                    <td>
                        @{{ convertToSiteDateFormat(subscriber.expiring_at) }}
                    </td>
                </tr>

                <tr>
                    <td>
                        PAN :
                    </td>
                    <td>
                        @{{ subscriber.pan }}
                    </td>
                </tr>
                <tr>
                    <td>
                        AADHAAR :
                    </td>
                    <td>
                        @{{ subscriber.aadhaar }}
                    </td>
                </tr>
                <?php if(isset($filesize) && isset($allowed_filesize)){ ?>
                <tr>
                    <td>
                        Storage Space Status :
                    </td>
                    <td>
                        Allowed: {{ $allowed_filesize }} MB,
                        Occupied: {{ $filesize }}MB,
                        Remaining: {{ $allowed_filesize-$filesize }} MB
                    </td>
                </tr>
                <?php } ?>

            </table>
            <a class="btn btn-default" href="{!! route('subscriptions.createorrenew') !!}">Renew</a>
        </div>

    </div>
</template>

<section id="login">
    <div class="container" id="subscriber-grid">
        <subscriber :subscriber='<?php echo json_encode($subscriber) ?>'
                    filesize="<?php echo isset($filesize) ? $filesize : '' ?>"
                    allowed_filesize="<?php echo isset($allowed_filesize) ? $allowed_filesize : '' ?>"
        >
        </subscriber>
    </div>
</section>
@stop

@section('script')

    <script>
        var app = new Vue({
            el: '#subscriber-grid'

        })
    </script>

@stop