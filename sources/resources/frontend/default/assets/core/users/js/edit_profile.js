
Vue.component('editprofile', {
    template: "#editpro-template",
    props: ['url', 'user', 'path'],
    data: function() {
        return {
            formData: new FormData(),
            errors: [],
            previewImage:''
        }
    },
    created: function () {
      this.user.oldpassword='';
        this.user.password='';
        this.user.password_confirmation='';
    },

    methods: {
        editProfile: function(){
            /*for(var i in this.user){
             this.formData.append(i, this.user[i]);
                console.log('key: ', i);
             }*/

            var fd = this.toFormData(this.user, this.formData);

            this.$http.post(this.url, fd).then((response) => {
                if(response.body.success){
                    location.href = response.body.redirectUrl;
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                if(response.status==422){
                    //this.errors = response.body;
                }
                //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                //document.getElementsByClassName('modal-body')[0].scrollTop=0;
                window.scrollTo(0, 0);
            });

        },
        onFileChange(e) {
            var files = e.target.files || e.dataTransfer.files;
            if (!files.length){
                return;
            }
            this.formData.append('imgfile', files[0]);
            if(files[0].type.match('image.*'))
            {
                this.createImage(files[0]);
            }
        },
        createImage(file) {
            var image = new Image();
            var reader = new FileReader();
            var vm = this;

            reader.onload = (e) => {
                vm.previewImage = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        removeImage: function (e) {
            this.previewImage = '';
            this.formData.delete('imgfile');
            var imgTextboxes = document.getElementsByClassName('choose');
            for (index in imgTextboxes){
                imgTextboxes[index].value='';
            }
        },
    }
});
