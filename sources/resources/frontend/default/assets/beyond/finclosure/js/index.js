var mixins = require('../../../theme/js/mixins/mixins');



Vue.component('finclosure', {
    mixins: [mixins.gridMixin],
    template: "#finclosure-template",
    props: ['fetchUrl', 'updateUrl', 'deleteUrl', 'saveUrl', 'editUrl', 'accountTypes'],
    data: function(){
        var defaultModel = function() {
            return {
                type: 'bank_account',
                bank_account:       { account_type:0 }
                ,
                demat_account:{depository:''}
                ,
                mutual_fund:{
                }
                ,
                locker:{
                }
                ,
                delete_joint_account_holders:[],
                delete_nominees : [],
                nominees:[],
                joint_account_holders:[]
            };
        };
        return {
            model: $.extend({}, {}, defaultModel),
            defaultModel: defaultModel,
            showModal: false,
            errors: {},
            index:'',
            modalTitle:'',
            message: '',
            laravelData: {},
            modelList: [],
            validationErrors: {}
        }
//model.type: 'bank_account'
},

    created: function(){
        this.getResults();
        document.addEventListener("keydown", (e) => {
            if (this.showModal && e.keyCode == 27) {
                this.showModal=false;
            }
        });
    },

methods:{

    getResults: function(page) {

        if (typeof page === 'undefined') {
            page = 1;
        }

        // Using vue-resource as an example
        this.$http.get(this.fetchUrl+'?page=' + page)
            .then(response => {
                return response.json();
            }).then(data => {
            this.modelList = data.data;
            this.laravelData = data;
        });
    },

    callShowPopUp: function(){
        this.modalTitle = 'Add Account';
        this.showPopUp();
    },

    editAccount: function (params, index) {
        this.validationErrors={};
        this.$set(this.model, 'nominees', this.ifContainsNullThenRemove(this.model.nominees, 'name'));
        this.edit(this.editUrl, params, index);

        this.modalTitle = 'Edit Account';
        this.showModal = true;

    },
    confirmDelete: function(index){
        this.index=index;
        this.modalTitle="Delete Account";
        this.showModal=true;
    },//end of confirmDelete

    afterModelSet: function(data){
        // set model values in case of edit
        //console.log('length: ', data.nominees.length);
        this.$set(this.model, 'nominees', data.nominees.length ? data.nominees : this.defaultModel().nominees);
        this.$set(this.model, 'joint_account_holders', data.joint_account_holders.length ? data.joint_account_holders : this.defaultModel().joint_account_holders);
        this.$set(this.model, 'delete_nominees', this.defaultModel().delete_nominees);
        this.$set(this.model, 'delete_joint_account_holders', this.defaultModel().delete_joint_account_holders);
        if(this.model.bank_account){
            this.$set(this.model.bank_account, 'account_type', this.model.bank_account.account_type?this.model.bank_account.account_type:0);
        }
    },

    saveFinclosure(financial_account_id)
    {
        this.validationErrors={};
        this.$set(this.model, 'nominees', this.ifContainsNullThenRemove(this.model.nominees, 'name'));
        this.$set(this.model, 'joint_account_holders', this.ifContainsNullThenRemove(this.model.joint_account_holders, 'name'));

        var url = financial_account_id ? this.routeUrl(this.updateUrl, {HOLDINGACCOUNT: financial_account_id}) : this.saveUrl;
        this.save(url);
    },

    deleteFinclosure()
    {
        var financial_account_id = this.modelList[this.index].financial_account_id;
        var url = financial_account_id ? this.routeUrl(this.deleteUrl, {HOLDINGACCOUNT: financial_account_id}) : '';
        this.remove(url);
    },

    addRow: function (property) {
        if(!this.model[property])
        {
            this.$set(this.model, property, [{name:''}]);
        }
        else {
            this.model[property].push({name: ''});
        }

    }, //end of addJointAccount

    removeRow: function (id, index, property) {
console.log(id, index, property);
        this.model[property].splice(index, 1);
        if(id)
        {
            this.model['delete_'+property].push(id);

        }

    } // end of removeJointAccount

}
});