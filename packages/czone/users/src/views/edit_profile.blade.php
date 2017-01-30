@extends('frontend::layouts.default')
@section('content')

    <h1><small>Edit Profile</small></h1>
<div id="edit-profile">

    <form method="POST" @submit.prevent="editProfile">

        <div class="input-group">
            <div class="input-group-addon">
                Name
            </div>
            <input class="form-control " name="name" placeholder="Name" type="text" v-model="user.name">
        </div>

        <div class="input-group">
            <div class="input-group-addon">
                Email
            </div>
            <input class="form-control " name="email" placeholder="Email" type="text" v-model="user.email" readonly>
        </div>

        <div class="input-group">
            <div class="input-group-addon">
                Mobile
            </div>
            <input class="form-control " name="mobile" placeholder="Mobile" type="text" v-model="user.mobile">
        </div>

        <div class="input-group">
            <div class="input-group-addon">
                Date Of Birth
            </div>
            <input class="form-control " name="date_of_birth" placeholder="Date Of Birth" type="text" v-model="user.date_of_birth">
        </div>

        <div class="input-group">
            <div class="input-group-addon">
                Image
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

@stop

@section('script')
    <script>

        Vue.component('modal', {
            template: '#modal-template'
        })

        new Vue({
            el: '#edit-profile',
            data: {
                user: {!! $user !!},
                url: '{!! route('myProfile.update') !!}',
                errors: [],
            },
            methods: {
                editProfile: function(){

                    this.$http.post(this.url, this.user).then((response) => {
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
                    this.createImage(files[0]);
                },
                createImage(file) {
                    var image = new Image();
                    var reader = new FileReader();
                    var vm = this;

                    reader.onload = (e) => {
                        vm.$set(vm.user, 'file', e.target.result);
                    };
                    reader.readAsDataURL(file);
                },
                removeImage: function (e) {
                    var vm = this;
                    vm.$set(vm.user, 'file', '');
                }

            }
        })
    </script>
@stop