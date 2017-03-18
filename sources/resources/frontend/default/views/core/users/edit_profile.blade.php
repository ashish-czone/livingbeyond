@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">


        <div  class="row" id="edit-profile">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>
            <div class="col-md-9">
                    <section class="form-heading">
                        <h4 class="text-center">Update Profile</h4>
                    </section>
                <form method="POST" @submit.prevent="editProfile" class="form-horizontal">
<div class="col-md-12 form-background">
                    <div class="form-group">
                        <label class="control-label col-md-2" for="name">Name:</label>
                        <div class="col-md-10">
                            <input class="form-control " name="name" placeholder="Name:" type="text" v-model="user.name" id="name"></div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2" for="email">Email:</label>
                        <div class="col-md-10">
                            <input class="form-control " name="email" placeholder="Email" type="text" v-model="user.email" id="email"></div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2" for="mobileno">Mobile No.:</label>
                        <div class="col-md-10">
                            <input class="form-control " name="mobile" placeholder="Mobile No:" type="text" v-model="user.mobile" id="mobileno"></div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2" for="dateofbirth">Date of Birth:</label>
                        <div class="col-md-10">
                            <input class="form-control " name="date_of_birth" placeholder="Date Of Birth" type="date" v-model="user.date_of_birth" id="dateofbirth">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label col-md-2" for="changeimage">Change Image:</label>
                        <div class="col-md-2">
                            <label class="input-group-btn">
                                <span class="btn btn-default btn-image">
                                  <input name="file"  type="file"  @change="onFileChange" style="display: none;" multiple id="changeimage">Browse image
                                </span>
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                    </div>
    <div class="col-md-offset-2 col-md-3">
                    <button type="submit" class="btn btn-default btn-block">Submit</button>
    </div>
</div>

                </form>
            </div>
        </div>
    </div>
</section>

@stop

@section('script')
<script src="<?php echo asset('frontend/js/mixins/mixins.js'); ?>"></script>
    <script>

        new Vue({
            el: '#edit-profile',
            data: {
                user: {!! $user !!},
                formData: new FormData(),
                url: '{!! route('myProfile.update') !!}',
                errors: [],
            },
            methods: {
                editProfile: function(){
                    /*for(var i in this.user){
                        this.formData.append(i, this.user[i]);
                    }*/

                    var fd = toFormData(this.user, this.formData);

                    this.$http.post(this.url, fd).then((response) => {
                        if(response.body.success){
                            location.href = response.body.redirectUrl;
                        }else{
                            this.$set(this, 'errors', response.body.message);
                        }

                    }, (response) => {
                        // error callback
                        this.$set(this, 'errors', response.data);
                    });

                },
                onFileChange(e) {
                    var files = e.target.files || e.dataTransfer.files;
                    if (!files.length)
                        return;
                    this.formData.append('file', files[0]);

                },
                removeImage: function (e) {
                    this.$set(this.user, 'file', '');
                }
            }
        })
    </script>
@stop