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
                <fieldset class="padding-fieldset form-background">
                    <div v-if="errors" class="row">
                        <div v-for="(error,index) in errors">
                            <p v-if="error" class="alert alert-danger"> @{{ error[0] }}
                                <a href="#" data-dismiss="alert" class="close">×</a>
                            </p>
                        </div>
                    </div>
                    <div class="row ">
                        <div class="col-md-offset-1 col-md-10">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="name">Name:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="name" name="name" type="text" v-model="user.name" placeholder="Name:"></div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="fathername">Father's Name:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="fathername" name="fathers_name" placeholder="Father's Name:" type="text" v-model="user.father">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="email">Email:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="email" name="email" placeholder="Email:" type="text" v-model="user.email" ></div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="mobileno">Mobile No.:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="mobileno" name="mobile" placeholder="Mobile No.:" type="text" v-model="user.mobile"></div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="dateofbirth">Date of Birth:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="dateofbirth" name="date_of_birth" placeholder="Date Of Birth:" type="date" v-model="user .date_of_birth"></div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="pancardno">Pan Card No.:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="pancardno" name="pan" placeholder="PAN Card No.*" type="text" v-model="user.pan"></div></div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="aadharcardno">Aadhar Card No.:</label>
                                <div class="col-md-9">
                                    <input class="form-control " id="aadharcardno" name="aadhaar" placeholder="Aadhaar Card No.*" type="text" v-model="user .aadhaar"></div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3">Subscription:</label>
                                <div class="col-md-9" style="margin-top:7px;">
                                    <div v-for="(subscriptionType, index) in subscriptionTypes" class="list-group">
                                            <ul class="list-group product-list-in-box subscription">
                                               <li class="list-group-item list-group-item-success">
                                                       <div class="select-plan">
                                                           <label class="radio-inline">
                                                               <input name="subscription_type_id" type="radio" :value="subscriptionType.subscription_type_id" v-model="user.subscription_type_id">
                                                               Select Plan
                                                           </label>
                                                       </div>
                                                    <span class="label label-success subscription-price"> @{{ subscriptionType.title }}</span>
                                                    <span class="badge badge-success">Rs. @{{ subscriptionType.amount }}</span>
                                               </li>
                                            </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3">Terms & Conditions:</label>
                                <div class="col-md-9">
                                    <input type="checkbox" v-model="user.tnc" value="yes">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-md-offset-3 col-xs-3 col-sm-3 col-md-3">
                                    <button type="submit" class="btn btn-default  pull-left">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <!-- <table class="table table-bordered table-responsive">
                     <tbody>
                     <tr class="active">
                         <th>Select</th>
                         <th>Subscription</th>
                         <th>Price</th>
                     </tr>
                     </tbody>


                     <tr v-for="(subscriptionType, index) in subscriptionTypes">

                         <td><input name="subscription_type_id" type="radio" :value="subscriptionType.subscription_type_id" v-model="user.subscription_type_id"> </td>
                         <td> @{{ subscriptionType.title }}</td>
                         <td>Rs. @{{ subscriptionType.amount }}</td>

                     </tr>

                     <tr><td colspan="3"><button type="submit" class="btn btn-default pull-left">Submit</button></td></tr>

                     </tbody>
                 </table>-->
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