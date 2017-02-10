@extends('frontend::layouts.default')
@section('content')

  <div class="container outer_wraper">
     <h3 class="heading">Edit Profile</h3>
       <div id="edit-profile">

            <form method="POST" @submit.prevent="editProfile" class="form-group">

                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-user"></span>
                    </div>
                    <input class="form-control " name="name" placeholder="Name:" type="text" v-model="user.name">
                </div>

                <div class="input-group">
                    <div class="input-group-addon">
                        <span class="glyphicon glyphicon-envelope"></span>
                    </div>
                    <input class="form-control " name="email" placeholder="Email" type="text" v-model="user.email" readonly>
                </div>

                <div class="input-group">
                    <div class="input-group-addon">
                       <span class="glyphicon glyphicon-phone"></span>
                    </div>
                    <input class="form-control " name="mobile" placeholder="Mobile No:" type="text" v-model="user.mobile">
                </div>

                <div class="input-group">
                    <div class="input-group-addon">
                       <span class="glyphicon glyphicon-calendar"></span>
                    </div>
                    <input class="form-control " name="date_of_birth" placeholder="Date Of Birth" type="text" v-model="user.date_of_birth">
                </div>

                <div class="input-group">
                    <div class="input-group-addon">
                      <span class="glyphicon glyphicon-camera"></span>
                    </div>
                    <div v-if="user.file">
                        <img :src="user.file" width="100" />
                        <button @click.prevent="removeImage">Remove image</button>
                    </div>
                    <div v-else>
                        <input class="form-control" name="file"  type="file"  @change="onFileChange">
                    </div>
                </div>

                <button type="submit" class="btn btn-default btn-block">Submit</button>

            </form>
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