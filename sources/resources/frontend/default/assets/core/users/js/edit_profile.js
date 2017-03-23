Vue.component('editprofile', {
    template: "#editpro-template",
    props: ['url', 'user'],
    data: function() {
        return {
            formData: new FormData(),
            errors: []
        }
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
            if (!files.length){
                return;
            }

            this.formData.append('file', files[0]);

        },
        removeImage: function (e) {
            this.$set(this.user, 'file', '');
        }
    }
});
