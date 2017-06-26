@extends('theme.layouts.inner_layout')
@section('content')

<template id="optout-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>
        <div class="col-md-9">
            <div v-if="parseInt(isActiveSubscriber)">
                <div v-if="parseInt(optout)">
                    <p>
                        You are already opted out of our service
                    </p>
                </div>
                <div v-else="">
                    <div v-if="!content">
                        <p align="center" style="margin-bottom: 0cm; line-height: 100%">YOU
                            HAVE CHOSEN TO OPT-OUT !!!</p>
                        <p align="center" style="margin-bottom: 0cm; line-height: 100%"><br>
                        </p>
                        <p align="center" style="margin-bottom: 0cm; line-height: 100%">ARE
                            YOU SURE YOU WANT TO OPT OUT OF LIVING BEYOND SUBSCRIPTION?</p>
                        <p align="center" style="margin-bottom: 0cm; line-height: 100%"><br>
                        </p>
                        <p align="center" style="margin-bottom: 0cm; line-height: 100%">PLEASE
                            NOTE THAT YOUR SUSBCRIPTION WILL BE TERMINATED WITH IMMEDIATE
                            EFFECT. IF YOU CHOOSE TO CONTINUE WITH OPT OUT, YOU SPECIFICALLY
                            AGREE THAT NO AMOUNT SHALL BE REFUNDED TOWARDS YOUR UNEXPIRED
                            SUBSCRIPTION PERIOD.</p>
                    </div>
                    <div v-else="">
                        @{{content}}
                    </div>


                    <div class="form-horizontal" v-if="!content">
                        <div class="form-group">
                            <label class="control-label col-md-3"></label>
                            <div class="col-md-9">
                                <button @click="optoutme" type="button" class="btn btn-default">Yes</button>
                                <button @click="clickedCancel" type="button" class="btn btn-default cancle-button js-submit">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else="">
                Your are not an active subscriber
            </div>
        </div>
    </div>
</template>

<section id="login">
    <div class="container" id="optout-grid">
       <optout optout-url="{{route('user.optout.save')}}"
                optout="{{\Auth::user()->optout}}"
               is-active-subscriber="{{ $isActiveSubscriber }}"
       ></optout>
    </div>
</section>

@stop

@section('script')

<script>
    var app    =  new Vue({
        el:"#optout-grid",
    });
</script>

@stop