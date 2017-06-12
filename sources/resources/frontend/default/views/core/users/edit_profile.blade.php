@extends('theme.layouts.inner_layout')
@section('content')
<template id="editpro-template">
    <div  class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <div class="col-md-9">
            <validation-errors :messages="validationErrors"></validation-errors>
            <section class="form-heading">
                <h4 class="text-center">Update Profile</h4>
            </section>
            <form method="POST" @submit.prevent="editProfile" class="form-horizontal">
                <div class="col-md-12 form-background">
                    <div class="form-group">
                        <label class="control-label col-xs-12 col-sm-12 col-md-3" for="name">Name</label>
                        <div class="col-xs-4 col-sm-3 col-md-2 mr">
                            <select class="form-control" v-model="user.salutation">
                                <option value="mr">Mr.</option>
                                <option value="mrs">Mrs.</option>
                            </select>
                        </div>
                        <div class="col-xs-8 col-sm-9 col-md-7">
                            <input class="form-control " name="name" placeholder="Name" type="text" v-model="user.name" id="name"></div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-3" for="email">Email</label>
                        <div class="col-md-9">
                            <input class="form-control " name="email" placeholder="Email" type="text" v-model="user.email" id="email" readonly></div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-3" for="mobileno">Mobile No.</label>
                        <div class="col-md-9">
                            <input class="form-control " name="mobile" placeholder="Mobile No." type="text" v-model="user.mobile" id="mobileno"></div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-3" for="dateofbirth">Date of Birth</label>
                        <div class="col-md-9">
                           <!-- <input type="date" v-model="user.date_of_birth" class="form-control">-->
                            <datepicker input-class="form-control" format="dd/MM/yyyy" v-model="user.date_of_birth"></datepicker>
                        </div>
                    </div>

                    <div class="form-group" v-if="user.profile_pic">
                        <label class="control-label col-md-3">Profile Pic</label>
                        <div class="col-md-9">
                            <img width="70" height="70" v-bind:src="path+'/'+user.profile_pic" class="img-circle">
                            <button type="button" @click="removeProfilePhoto">x</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="control-label col-md-3" for="changeimage">Change Image</label>
                        <div class="col-md-9">
                            <!--<label class="input-group-btn">
                                                <span class="btn btn-default btn-image">
                                                    Browse <input @change="onFileChange" type="file" style="display: none;">
                                                </span>

                            </label>-->
                            <input accept="image/*"  @change="onFileChange" type="file" class="file"/>
                            <div class="input-group">
                              <span class="input-group-btn">
                                  <button type="button" class="browse btn btn-default btn-image">Browse</button>
                              </span>
                                <input type="text" class="form-control form-image choose"  disabled placeholder="No file chosen">
                            </div>
                            <div v-if="previewImage" class="col-xs-12 col-sm-12 col-md-12 nopadding img-top">
                                <img width="85" v-bind:src="previewImage" class="img-thumbnail">
                                <button type="button" @click="removeImage($event,0)">x</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="oldpassword" class="col-md-3 control-label" form="oldpassword">Current Password</label>

                        <div class="col-md-9">
                            <input id="oldpassword" type="password" class="form-control" v-model="user.oldpassword" placeholder="Current Password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="col-md-3 control-label" form="password">Password</label>

                        <div class="col-md-9">
                            <input id="password" type="password" class="form-control" v-model="user.password" placeholder="Password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password-confirm" class="col-md-3 control-label" form="">Confirm Password</label>
                        <div class="col-md-9">
                            <input id="confirmpassword" type="password" class="form-control" v-model="user.password_confirmation" placeholder="Confirm Password">

                        </div>
                    </div>


                    <div class="col-md-offset-3 col-md-6">
                        <button type="submit" class="btn btn-default">Submit</button>
                        <a href="{{ route('myProfile') }}" class="btn btn-default cancle-button js-submit">Cancel</a>
                    </div>

                </div>

            </form>
        </div>
    </div>
</template>
<!--suppress JSAnnotator -->
<section id="login">
    <div class="container" id="edit-profile">
        <editprofile url="<?php echo route('myProfile.update') ?>"
                        :usr='<?php echo json_encode($user) ?>'
                     path="<?php echo asset('/storage') ?>"
        >
        </editprofile>
    </div>
</section>

@stop

@section('script')

    <script>
        new Vue({
            el: '#edit-profile'
        });
    </script>
@stop