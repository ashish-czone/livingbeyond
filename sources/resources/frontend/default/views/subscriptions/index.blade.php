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

                                    <select required class="form-control" name="state"  v-bind:value="user.state">
                                        <option value="">Select State</option>
                                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                        <option value="Andhra Pradesh">Andhra Pradesh</option>
                                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                        <option value="Assam">Assam</option>
                                        <option value="Bihar">Bihar</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Chhattisgarh">Chhattisgarh</option>
                                        <option value="Dadra and Nagar Haveli">Dadra and Nagar Haveli</option>
                                        <option value="Daman and Diu">Daman and Diu</option>
                                        <option value="Delhi">Delhi</option>
                                        <option value="Goa">Goa</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Haryana">Haryana</option>
                                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                        <option value="Jharkhand">Jharkhand</option>
                                        <option value="Karnataka">Karnataka</option>
                                        <option value="Kerala">Kerala</option>
                                        <option value="Lakshadweep">Lakshadweep</option>
                                        <option value="Madhya Pradesh">Madhya Pradesh</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Manipur">Manipur</option>
                                        <option value="Meghalaya">Meghalaya</option>
                                        <option value="Mizoram">Mizoram</option>
                                        <option value="Nagaland">Nagaland</option>
                                        <option value="Orissa">Orissa</option>
                                        <option value="Pondicherry">Pondicherry</option>
                                        <option value="Punjab">Punjab</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                        <option value="Sikkim">Sikkim</option>
                                        <option value="Tamil Nadu">Tamil Nadu</option>
                                        <option value="Tripura">Tripura</option>
                                        <option value="Uttaranchal">Uttaranchal</option>
                                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                                        <option value="West Bengal">West Bengal</option>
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