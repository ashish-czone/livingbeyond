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
            @if(\Auth::user()->optout)
            <p>
                You are already opted out of our service
            </p>
            @endif
            <div class="form-horizontal">
                <div class="form-group">
                    <label class="control-label col-md-6">Are you sure you want to opt out of our service?</label>
                    <div class="col-md-6">
                        <button @click="optoutme" type="button" class="btn btn-default">Yes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<section id="login">
    <div class="container" id="optout-grid">
       <optout optout-url="{{route('user.optout.save')}}"></optout>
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