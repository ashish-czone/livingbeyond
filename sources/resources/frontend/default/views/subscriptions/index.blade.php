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

            <validation-errors :messages="validationErrors"></validation-errors>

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

                                    <?php
                                            $state  =   old('state')!='' ? old('state') : \Auth::user()->state;
                                    ?>
                                    <select required class="form-control" name="state">
                                        <option value="" @if ($state=="") {{'selected'}} @endif>Select State</option>
                                        <option value="Andaman and Nicobar Islands" @if ($state=="Andaman and Nicobar Islands") {{'selected'}} @endif>Andaman and Nicobar Islands</option>
                                        <option value="Andhra Pradesh" @if ($state=="Andhra Pradesh") {{'selected'}} @endif>Andhra Pradesh</option>
                                        <option value="Arunachal Pradesh" @if ($state=="Arunachal Pradesh") {{'selected'}} @endif>Arunachal Pradesh</option>
                                        <option value="Assam" @if ($state=="Assam") {{'selected'}} @endif>Assam</option>
                                        <option value="Bihar" @if ($state=="Bihar") {{'selected'}} @endif>Bihar</option>
                                        <option value="Chandigarh" @if ($state=="Chandigarh") {{'selected'}} @endif>Chandigarh</option>
                                        <option value="Chhattisgarh" @if ($state=="Chhattisgarh") {{'selected'}} @endif>Chhattisgarh</option>
                                        <option value="Dadra and Nagar Haveli" @if ($state=="Dadra and Nagar Haveli") {{'selected'}} @endif>Dadra and Nagar Haveli</option>
                                        <option value="Daman and Diu" @if ($state=="Daman and Diu") {{'selected'}} @endif>Daman and Diu</option>
                                        <option value="Delhi" @if ($state=="Delhi") {{'selected'}} @endif>Delhi</option>
                                        <option value="Goa" @if ($state=="Goa") {{'selected'}} @endif>Goa</option>
                                        <option value="Gujarat" @if ($state=="Gujarat") {{'selected'}} @endif>Gujarat</option>
                                        <option value="Haryana" @if ($state=="Haryana") {{'selected'}} @endif>Haryana</option>
                                        <option value="Himachal Pradesh" @if ($state=="Himachal Pradesh") {{'selected'}} @endif>Himachal Pradesh</option>
                                        <option value="Jammu and Kashmir" @if ($state=="Jammu and Kashmir") {{'selected'}} @endif>Jammu and Kashmir</option>
                                        <option value="Jharkhand" @if ($state=="Jharkhand") {{'selected'}} @endif>Jharkhand</option>
                                        <option value="Karnataka" @if ($state=="Karnataka") {{'selected'}} @endif>Karnataka</option>
                                        <option value="Kerala" @if ($state=="Kerala") {{'selected'}} @endif>Kerala</option>
                                        <option value="Lakshadweep" @if ($state=="Lakshadweep") {{'selected'}} @endif>Lakshadweep</option>
                                        <option value="Madhya Pradesh" @if ($state=="Madhya Pradesh") {{'selected'}} @endif>Madhya Pradesh</option>
                                        <option value="Maharashtra" @if ($state=="Maharashtra") {{'selected'}} @endif>Maharashtra</option>
                                        <option value="Manipur" @if ($state=="Manipur") {{'selected'}} @endif>Manipur</option>
                                        <option value="Meghalaya" @if ($state=="Meghalaya") {{'selected'}} @endif>Meghalaya</option>
                                        <option value="Mizoram" @if ($state=="Mizoram") {{'selected'}} @endif>Mizoram</option>
                                        <option value="Nagaland" @if ($state=="Nagaland") {{'selected'}} @endif>Nagaland</option>
                                        <option value="Orissa" @if ($state=="Orissa") {{'selected'}} @endif>Orissa</option>
                                        <option value="Pondicherry" @if ($state=="Pondicherry") {{'selected'}} @endif>Pondicherry</option>
                                        <option value="Punjab" @if ($state=="Punjab") {{'selected'}} @endif>Punjab</option>
                                        <option value="Rajasthan" @if ($state=="Rajasthan") {{'selected'}} @endif>Rajasthan</option>
                                        <option value="Sikkim" @if ($state=="Sikkim") {{'selected'}} @endif>Sikkim</option>
                                        <option value="Tamil Nadu" @if ($state=="Tamil Nadu") {{'selected'}} @endif>Tamil Nadu</option>
                                        <option value="Tripura" @if ($state=="Tripura") {{'selected'}} @endif>Tripura</option>
                                        <option value="Uttaranchal" @if ($state=="Uttaranchal") {{'selected'}} @endif>Uttaranchal</option>
                                        <option value="Uttar Pradesh" @if ($state=="Uttar Pradesh") {{'selected'}} @endif>Uttar Pradesh</option>
                                        <option value="West Bengal" @if ($state=="West Bengal") {{'selected'}} @endif>West Bengal</option>
                                    </select>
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
                                    <select class="form-control" required name="country">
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
        <?php
        $velidationerrors=[];
                if(count($errors->all()))
                {
                    foreach($errors->all() as $key=>$value)
                    {
                        $velidationerrors[$key]=[$value];
                    }
                }
        ?>

        <subscription :usr='<?php echo $user ?>'
                      url='<?php echo route("payment.postForm") ?>'
                      :subscription-types='<?php echo $subscriptionTypes ?>'
                      :validation-err="<?php echo htmlspecialchars(json_encode((object)$velidationerrors), ENT_QUOTES, 'UTF-8');?>"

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