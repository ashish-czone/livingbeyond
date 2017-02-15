@extends('frontend.layouts.inner_layout')
@section('content')

<div class="container outer_wraper">
    <div class="row"><div class="col-md-12"> <h3 class="heading">Sign Up</h3></div></div>

    <div  class="row" id="edit-profile">
        <div class="col-md-3">
            <div class="panel panel-default login-left-section">
                <ul class="list-group list-unstyled">
                    <li><a href="<?php echo route('login'); ?>">User Login</a></li>
                    <li><a href="<?php echo route('registration'); ?>">User Sign Up</a></li>
                    <li><a href="<?php echo route('user.forgotPassword'); ?>">Change Password</a></li>
                    <li><a href="<?php echo route('subscriptions.create'); ?>">Subscription</a></li>
                    <li><a href="<?php echo route('documents'); ?>">Documents</a></li>
                    <li><a href="<?php echo route('logout'); ?>">Logout</a></li>

                </ul>
            </div>
        </div>
        <div class="col-md-9">
            <form method="POST" @submit.prevent="editProfile" class="form-group">

                <div class="form-group">
                    <label class="control-label col-md-2">Name:</label>
                    <div class="col-md-10">
                    <input class="form-control " name="name" placeholder="Name:" type="text" v-model="user.name"></div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2">Email:</label>
<div class="col-md-10">
                    <input class="form-control " name="email" placeholder="Email" type="text" v-model="user.email" readonly></div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2">Mobile No.:</label>
                    <div class="col-md-10">
                    <input class="form-control " name="mobile" placeholder="Mobile No:" type="text" v-model="user.mobile"></div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2">Date of Birth:</label>
                    <div class="col-md-10">
                    <input class="form-control " name="date_of_birth" placeholder="Date Of Birth" type="text" v-model="user.date_of_birth">
                    </div>
                </div>

                <div class="form-group">
                    <label class="control-label col-md-2">Change Image:</label>
                    <div v-if="user.file">
                        <img :src="user.file" width="100" />
                        <button @click.prevent="removeImage">Remove image</button>
                    </div>
                    <div v-else>
                        <input class="filestyle" name="file"  type="file"  @change="onFileChange">
                    </div>
                </div>

                <button type="submit" class="btn btn-default btn-block">Submit</button>

            </form>
        </div>
    </div>
</div>

@stop

@section('script')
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
                    for(var i in this.user){
                        this.formData.append(i, this.user[i]);
                    }
                    this.$http.post(this.url, this.formData).then((response) => {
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