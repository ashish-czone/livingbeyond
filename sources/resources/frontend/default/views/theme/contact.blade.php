@extends('theme.layouts.inner_layout')
@section('content')
<template id="contact-template">
    <section id="contatct" class="about-us">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <h1>Contact Us</h1>
                <div class="divider"></div>
                <!--<p>Living Beyond Page</p>-->
            </div>
            <div class="row contact">
                <!--<div class="col-sm-4">
                    <h3>HS Tech Support </h3>
                    <hr>
                    <address>
                        <strong>USA address:</strong> eNest LLC 4809, E Thistle Landing, Dr. Suit 100 AZ 85044 USA ,<br>
                        <strong>Phone:</strong> +1-888-414-6658
                    </address>

                    <address>
                        <strong>Germany Address:</strong>  (Haftungsbeschraenkt/Limited-Liability), Morsering 2, Munich 80937 Germany , <br>
                        <strong>Phone:</strong> +49 151 2757 2810
                    </address>
                </div>-->

                <div class="col-md-12 contact-form">
                    <validation-errors :messages="validationErrors"></validation-errors>
                    <form id="contact" @submit.prevent="sendIt" method="post" class="form-horizontal" role="form">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-md-4" for="name">
                                    Name:
                                </label>
                                <div class="col-xs-12 col-md-8">
                                    <input autofocus class="form-control" id="name" v-model.trim="info.name" placeholder="Name:" type="text" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-md-4" for="email">
                                    Email:
                                </label>
                                <div class="col-xs-12 col-md-8">
                                    <input class="form-control" id="email" v-model.trim="info.email" placeholder="Email:" type="email" required />
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-md-4" for="phone">
                                    Phone No.:
                                </label>
                                <div class="col-xs-12 col-md-8">
                                    <input class="form-control" id="phone" v-model.trim="info.phone" placeholder="Phone No.:" type="text" required />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-xs-12 col-md-4" for="type">
                                    Communication Type:
                                </label>
                                <div class="col-xs-12 col-md-8">
                                    <select required v-model.trim="info.communicationtype" class="form-control" id="type">
                                        <option value="">Select Type</option>
                                        <option value="Feedback">Feedback</option>
                                        <option value="Service Issue">Grievance/Service Issue</option>
                                        <option value="Feature Request">Feature Request</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-xs-12 col-md-4" for="address">
                                    Address:
                                </label>
                                <div class="col-xs-12 col-md-8">
                                    <input class="form-control" id="address" v-model.trim="info.address" placeholder="Address:" type="text" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-xs-12 col-md-2" for="message">
                                    Message:
                                </label>
                                <div class="col-xs-12 col-md-10">
                                    <textarea required class="form-control" id="message" v-model.trim="info.msg" placeholder="Message:"></textarea>
                                </div>
                            </div>

                        </div>
                        <br />
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-xs-12 col-md-12 text-center">
                                    <button class="btn btn-default" type="submit">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>
    <section>
        <div class="container" id="template-container">
            <contact-us
            url="<?php echo route('contact.send'); ?>"
            ></contact-us>
        </div>
    </section>
@stop

@section('script')
<script>
    // create a root instance
    new Vue({
        el: '#template-container'
    })
</script>
@endsection