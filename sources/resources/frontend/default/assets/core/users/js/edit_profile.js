import Datepicker from 'vuejs-datepicker';

Vue.component('editprofile', {
    template: "#editpro-template",
    props: ['url', 'user', 'path'],
    data: function() {
        return {
            formData: new FormData(),
            errors: [],
            previewImage:'',
            validationErrors:{},
        }
    },
    created: function () {
      this.user.oldpassword='';
        this.user.password='';
        this.user.password_confirmation='';
    },

    components: {
        Datepicker
    },

    methods: {
        editProfile: function(){
            this.validationErrors={};
            /*for(var i in this.user){
             this.formData.append(i, this.user[i]);
                console.log('key: ', i);
             }*/
            this.user.date_of_birth=this.getDBDateFormat(this.user.date_of_birth);

            var fd = this.toFormData(this.user, this.formData);

            this.$http.post(this.url, fd).then((response) => {
                if(response.body.success){
                    location.href = response.body.redirectUrl;
                }else{
                    this.$set(this, 'validationErrors', response.body.message);
                }

            }, (response) => {
                // error callback
                if(response.status==422){
                    this.validationErrors = response.body;
                }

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
