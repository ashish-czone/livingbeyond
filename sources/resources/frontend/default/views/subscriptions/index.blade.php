@extends('theme.layouts.inner_layout')
@section('content')
<template id="subscription-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9">
            <section class="form-heading">
                <h4 class="text-center">Subscription </h4>
            </section>

            <form method="POST" @submit.prevent="subscribe" class="form-horizontal">
                <validation-errors :messages="validationErrors"></validation-errors>
                <fieldset class="padding-fieldset form-background">
                    <div class="row ">
                        <div class="col-md-offset-1 col-md-10">

                            <div class="form-group">
                                <label class="control-label col-md-4" for="pancardno">PAN Card No. :</label>
                                <div class="col-md-8">
                                    <input class="form-control " id="pancardno" name="pan" placeholder="PAN Card No.*" type="text" v-model="user.pan"></div></div>

                            <div class="form-group">
                                <label class="control-label col-md-4" for="aadharcardno">AADHAAR Card No. :</label>
                                <div class="col-md-8">
                                    <input class="form-control " id="aadharcardno" name="aadhaar" placeholder="AADHAAR Card No.*" type="text" v-model="user .aadhaar"></div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4">Subscription :</label>
                                <div class="col-md-8" style="margin-top:7px;">
                                    <div v-for="(subscriptionType, index) in subscriptionTypes" class="list-group">
                                                               <input name="subscription_type_id" type="radio" :value="subscriptionType.subscription_type_id" v-model="user.subscription_type_id" class="radio-inline">
                                                    <span> @{{ subscriptionType.title }}</span>
                                                    <span>Rs. @{{ subscriptionType.amount }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4">Terms & Conditions :</label>
                                <div class="col-md-8">
                                        <input type="checkbox" v-model="user.tnc" value="yes" class="checkbox" style="margin-top: 5px;">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-offset-4 col-xs-3 col-sm-2 col-md-3">
                                    <button type="submit" class="btn btn-default  pull-left">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </form>
        </div>

    </div>
</template>

<section id="login">
    <div class="container" id="subscription-grid">
        <subscription :user='<?php echo $user ?>'
                      url='<?php echo route("order.store") ?>'
                      :subscription-types='<?php echo $subscriptionTypes ?>'
        >

        </subscription>

    </div>
</section>
@stop

@section('script')

    <script>
        var app = new Vue({
            el: '#subscription-grid'

        })


    </script>

@stop