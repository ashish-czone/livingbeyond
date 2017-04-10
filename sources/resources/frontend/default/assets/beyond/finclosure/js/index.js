var mixins = require('../../../theme/js/mixins/mixins');



Vue.component('finclosure', {
    mixins: [mixins.gridMixin],
    template: "#finclosure-template",
    props: ['modelList', 'updateUrl', 'deleteUrl', 'saveUrl', 'editUrl', 'accountTypes'],
    data: function(){
        var defaultModel = function() {
            return {
                type: 'bank_account',
                bank_account:       {  }
                ,
                demat_account:{            depository:''        }
                ,
                mutual_fund:{
                }
                ,
                locker:{
                }
                ,
                delete_joint_account_holders:[],
                delete_nominees : [],
                nominees:[{name: ''}],
                joint_account_holders:[{name: ''}]
            };
        };
        return {
            model: $.extend({}, {}, defaultModel),
            defaultModel: defaultModel,
            showModal: false,
            errors: {},
            index:'',
            modalTitle:'',
            message: ''
        }
//model.type: 'bank_account'
},


methods:{
    callShowPopUp: function(){
        this.modalTitle = 'Add Account';
        this.showPopUp();
    },

    editAccount: function (params, index) {

        //this.model.;
        this.edit(this.editUrl, params, index);
        this.modalTitle = 'Edit Account';
        this.showModal = true;
    },
    confirmDelete: function(index){
        this.index=index;
        this.modalTitle="Delete Account";
        this.showModal=true;
    },//end of confirmDelete

    saveFinclosure(financial_account_id)
    {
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

        this.model[property].splice(index, 1);
        if(id)
        {
            this.model['delete_'+property].push(id);

        }

    } // end of removeJointAccount

}
});