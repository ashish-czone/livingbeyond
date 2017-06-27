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

            @if (count($errors) > 0)
            <div class="validation-errors alert alert-danger" role="alert" transition="fade">
                <button type="button" class="close" @click="remove()">
                    <span aria-hidden="true">&times;</span>
                </button>
                @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <section class="form-heading">
                <h4 class="text-center">Subscription </h4>
            </section>

            <form method="POST" v-bind:action="url" class="form-horizontal">

                <fieldset class="padding-fieldset form-background">
                    <div class="row ">
                        <div class="col-md-offset-1 col-md-10">

                            <div class="form-group">
                                <label class="control-label col-md-4">Subscription</label>
                                <div class="col-md-8" style="margin-top:7px;">
                                    <div v-for="(subscriptionType, index) in subscriptionTypes" class="list-group">
                                        <input v-bind:id="'type'+index" name="subscription_type_id" type="radio" :value="subscriptionType.subscription_type_id" v-model="user.subscription_type_id" class="radio-inline"  :checked="subscriptionType.subscription_type_id==parseInt('{{old('subscription_type_id')}}')?true:false">
                                        <label v-bind:for="'type'+index">@{{ subscriptionType.title }} Rs. @{{ subscriptionType.amount }}</label>
                                    </div>
                                </div>
                            </div>
                            <!---------------------- payment form -------------------------->
                            <input type="hidden" name="channel" value="10">
                            <input type="hidden" name="account_id" value="24723">
                            <input type="hidden" name="mode" value="LIVE">
                            <input type="hidden" name="currency" value="INR" >

                            <div>
                                <label class="control-label">Billing Address</label>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-4">Name</label>
                                <div class="col-md-8">
                                    <input required name="name" class="form-control" type="text" value="@if(old('name')!=''){{old('name')}}@else{{ \Auth::user()->name }}@endif" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">Email</label>
                                <div class="col-md-8">
                                    <input class="form-control" required name="email" type="text" value="@if(old('email')!=''){{old('email')}}@else{{ \Auth::user()->email }}@endif" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">Phone</label>
                                <div class="col-md-8"><input class="form-control" required name="phone" type="text" value="@if(old('phone')!=''){{old('phone')}}@else{{ \Auth::user()->mobile }}@endif" /></div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">Address</label>
                                <div class="col-md-8">
                                    <textarea class="form-control" required name="address">@if(old('address')!=''){{old('address')}}@else{{ \Auth::user()->address }}@endif</textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">City</label>
                                <div class="col-md-8">
                                    <input class="form-control" required name="city" type="text" value="@if(old('city')!=''){{old('city')}}@else{{ \Auth::user()->city }}@endif" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">State/Province</label>
                                <div class="col-md-8">
                                    <input class="form-control" required name="state" type="text" value="@if(old('state')!=''){{old('state')}}@else{{ \Auth::user()->state }}@endif" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">ZIP/Postal Code</label>
                                <div class="col-md-8">
                                    <input class="form-control" required name="postal_code" type="text" value="@if(old('postal_code')!=''){{old('postal_code')}}@else{{ \Auth::user()->pin }}@endif" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4">Country</label>
                                <div class="col-md-8">
                                    <input type="hidden" name="countryFullName" v-bind:value="user.countryFullName">
                                    <select @change="setCountryFullName" class="form-control" required name="country">
                                        <option value="IND" selected>India</option>
                                    </select>
                                </div>
                            </div>

                            <!---------------------- payment form -------------------------->
                            <div class="form-group">
                                <label for="tnc" class="control-label col-md-4">Terms & Conditions</label>
                                <div class="col-md-8">
                                    <label class="checkbox-inline">
                                    <input id="tnc" type="checkbox" name="tnc">
                                        <a href="<?php echo route('tnc'); ?>">I agree to the terms and conditions </a>
                                    </label>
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
        <subscription :usr='<?php echo $user ?>'
                      url='<?php echo route("payment.postForm") ?>'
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