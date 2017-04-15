Vue.component('consultants',{
    template: '#consultants-template',
    props: ['fetchUrl', 'saveUrl', 'editUrl', 'deleteUrl', 'updateUrl', 'serviceProviderTypes'],
    data: function () {
        return {
            obj: {service_provider:''},
            showModal: false,
            errors: {},
            modalTitle: '',
            index: '',
            message:'',
            laravelData: {},
            consultants:[],
            validationErrors: {},
        };
    },

    created: function(){
        this.getResults();
    },

methods: {

    getResults: function(page) {
        console.log('working');
        if (typeof page === 'undefined') {
            page = 1;
        }

        // Using vue-resource as an example
        this.$http.get(this.fetchUrl+'?page=' + page)
            .then(response => {
                return response.json();
            }).then(data => {
            this.consultants = data.data;
            this.laravelData = data;
        });
    },

    showPopUp: function(){
        this.modalTitle = 'Add Consultant';
        this.showModal = true;
        this.errors = {};
        this.obj = {service_provider:''};
        this.index = '';
    },

    saveBSection: function(id){
        this.validationErrors={};
        if(id){
            var url = this.routeUrl(this.updateUrl, {CONSULTANT: id});
        }else{
            var url = this.saveUrl;
        }
        this.$http.post(url, this.obj).then((response)=>{
            //SUCCESS

            //for handling any permission issue thrown by laravel
            if(response.body.message)
            {
                this.message=response.body.message;
                this.showModal = false;
                //window.scrollTo(0, 0);
                return true;
            }

            if(id)
            {
                // update case
                this.consultants[this.index] = response.body.success ? response.body.data : this.consultants[this.index];
                this.index = '';
                this.showModal = false;
            }
            else {
                // save case
                response.body.success ? this.consultants.push(response.body.data) : '';
                this.showModal = false;
            }
            console.log('success: ', response);
        }, (response)=>{
            //FAILED
            console.log('failed: ', response);
            if(response.status==422){
                this.validationErrors = response.body;
            }
            //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
            //document.getElementsByClassName('modal-body')[0].scrollTop=0;
            //window.scrollTo(0, 0);
        });
    },

    editConsultant: function(id, index){
        this.validationErrors={};
        var url = this.routeUrl(this.editUrl, {CONSULTANT: id});
        this.index = index;
        this.$http.get(url).then(function(response){
            //success
            console.log('success: ', response);
            if(response.body.success)
            {
                this.obj = response.body.data;
                this.modalTitle = 'Edit Consultant';
                this.showModal = true;
            }
        },function(response){
            //fail
            if(response.status==422){
                this.validationErrors = response.body;
            }
            console.log('failed: ', response);
        });
    },

    deleteConsultant: function(){
        var id= this.consultants[this.index].consultant_id;

        var url = this.routeUrl(this.deleteUrl, {CONSULTANT: id});
        this.$http.post(url).then(function(response){
            console.log('success: ', response);
            if(response.body.success==1)
            {
                this.consultants.splice(this.index, 1);
                this.index = '';
                this.showModal = false;
            }

        },function(response){
            if(response.status==422){
                this.validationErrors = response.body;
            }
            console.log('failed: ', response);
        });
    },

    confirmDelete: function(index){
        this.index = index;
        this.modalTitle = "Delete Consultant";
        this.showModal = true;

    },//end of confirmDelete
}
});

