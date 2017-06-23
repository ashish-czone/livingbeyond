
var mixins = require('../../../theme/js/mixins/mixins');

defaultModel = function()
{
    return {

        delete_documents: [],
        // above obj will help to remove attached documents with investment
        notes:'',
        investment_type: '',
        fixed_deposit :{
            bank_name:null,
        }
        ,
        corporate_deposit:{

        }
        ,
        bond_debenture:{
        }
        ,
        recurring_deposit:{
            bank_name:null,
        }
        ,
        equity_shares_listed:{
            demat_account_number: null
        }
        ,
        equity_shares_unlisted:{
        }
        ,
        mutual_fund:{
        }
        ,
        credit_card:{
            issuer_bank:null
        }
        ,
        loan_given:{
            interest_calculation_method:'simple',
            rate_pa_pm
                :
                'pm'
        }
        ,
        loan_taken:{
            interest_calculation_method:'simple',
            rate_pa_pm
                :
                'pm'
        }
        ,
        insurance_product:{
            service_provider_personnel:null,
        }
        ,
        nps:{
        }
        ,
        pf:{
            pf_type:''
        }
        ,
        nsc:{
        }
        ,
        other:{
        }
        ,
        delete_nominees:[],
        nominees : [{name:''}],
        mode :
        {
            physical_account_type
                :
                null,
            mode_type: 'online',
            financial_account
            :
            null, consultant
            :
            null, stored_other
            :
            null, online_account_type
            :
            null,
        }
        ,


    };
};

Vue.component('investments', {
    mixins: [mixins.gridMixin],
    template:"#investments-template",
    props:['path', 'investmentTypes', 'banks', 'lockers', 'consultants', 'demats', 'mutual_funds', 'saveUrl', 'editUrl', 'updateUrl', 'deleteUrl', 'loadInvestmentsOfTypeUrl', 'supportedImageTypes'],

    data: function(){
        return{
            file_titles:[{title:'', image:'', fakepath:'', file:null}],
            validationErrors: {},
            laravelData: {},
            form_data: new FormData(),
            bankName: '',
            message:'',
            showModal: false,
            modalTitle: '',
            index:'',
            errors:{},
            modelList: [],
            model: defaultModel(),
            defaultModel: defaultModel,
            investmentSelector:'',
            tableHeaders: {
                fixed_deposit:{bank_name: 'Bank Name', deposit_number: "Deposit Number", amount: 'Amount', maturity_date: 'Maturity Date'},
                corporate_deposit:{corporate_name: 'Company Name', certificate_number: 'Deposit No.', amount:'Amount',  maturity_date: 'Maturity Date'},
                bond_debenture:{
                    bond_debenture_name: 'Company Name', certificate_number: 'Deposit No.', amount:'Amount', maturity_date: 'Maturity Date'
                },
                recurring_deposit:{
                    bank_name: 'Bank Name', deposit_number: "Deposit Number", amount: 'Amount'
                },
                equity_shares_listed:{
                    depository_participant: 'DP Name', demat_account_no: 'Demat A/c No', share_name: 'Name Of Share', number_of_shares_held: 'No Of Shares Held'
                },
                equity_shares_unlisted:{
                    company_name: 'Name of the Company', corporate_identification_number: 'Company CIN', number_of_shares_held:'No of Shares Held', share_certificate_number:'Share Certificate Nos'
                },
                mutual_fund:{
                    fund_house_name:'Fund House Name', scheme_name: 'Scheme', units_held: 'Units Held'
                },
                credit_card:{
                    bank_name:'Issuer Bank', credit_card_number: 'Card Number',  card_type: 'Type'
                },
                loan_given:{
                    borrower_name:'Borrower Name', amount_due:'Amount Due'
                },
                loan_taken:{
                    lender_name:'Lender Name', amount_due:'Amount Due'
                },
                insurance_product:{
                    insurance_company_name: 'Name of the Insurance Co',policy_name: 'Policy Name', policy_number:'Policy Number', insured_name: 'Insured Name', sum_assured: 'Sum Assured'
                },
                nps:{holder_name: 'Name Of Account Holder', permanent_retirement_account_number: 'PRAN' , accumulated_balance: 'Accumulated Balance'},
                pf:{
                    holder_name: 'Name Of Account Holder', pf_membership_number: 'PF Membership No.', 	universal_account_number:'Universal A/c No.', accumulated_balance: 'Accumulated Balance'
                },
                nsc:{ holder_name: 'Name Of Account Holder', certificate_number:'Certificate No.', amount: 'Amount', date_of_maturity: 'Maturity Date'},
                other:{investor_name: 'Investor Name', type_of_investment: 'Investment Type', date_of_maturity: 'Maturity Date'}
            }
        }

    },

    created:function (){
        document.addEventListener("keydown", (e) => {
            if (this.showModal && e.keyCode == 27) {
                this.showModal=false;
                this.reset();
            }
        })
    },

    watch:{
        'file_titles':function(){
            if(!this.file_titles.length){
               this.add_file();
            }
        },

        'model.nominees':function(){
            if(!this.model.nominees.length){
                this.addRow('nominees',{name:''});
            }
        }
    },

    methods: {

        resetMode:function()
        {
            var obj = defaultModel();
            this.$set(this.model.mode, 'financial_account', obj.mode.financial_account);
            this.$set(this.model.mode, 'consultant', obj.mode.consultant);
            this.$set(this.model.mode, 'stored_other', obj.mode.stored_other);
            this.$set(this.model.mode, 'online_account_type', obj.mode.online_account_type);
            this.$set(this.model.mode, 'physical_account_type', obj.mode.physical_account_type);
        },

        loadInvestment: function(){
            this.getResults();
        },

        add_file: function()
        {
            this.file_titles.push({title:'', image:'', fakepath:'', file:null});
        },

        remove_file:function(index)
        {
            this.file_titles.splice(index, 1);
        },

        onFileChange:function(eve, ind) {

            var files = eve.target.files || eve.dataTransfer.files;
            if (!files.length)
                return;


            if(files[0].type.match('image.*'))
            {
                this.createImage(files[0], ind);
            }else{
                this.file_titles[ind].image=this.path+"/uploads/pdf_default.png";
            }

            this.file_titles[ind].fakepath=files[0].name;
            this.file_titles[ind].file=files[0];

        },// end of on file change method

        createImage:function(file, index) {
            //console.log(file, index);
            var image = new Image();
            var reader = new FileReader();
            reader.onload = (e) => {
                this.$set(this.file_titles[index], 'image', e.target.result);
            };
            reader.readAsDataURL(file);
        },

        /*removeImage: function (ind) {
            var imgTextboxes = document.getElementsByClassName('choose');
            for (index=0;index<imgTextboxes.length; index++){

                if(ind==index){
                    imgTextboxes[index].value='';
                }
            }
        },*/

        getSrc: function(doc){
            //this method is getting used in index.php
            return this.parseJson(doc.thumbnails)?this.parseJson(doc.thumbnails).SMALL_IMAGE:doc.file_path;
        },

        parseJson: function(str){
            return JSON.parse(str);
        },

        setNullIfEmpty: function(currentValue,obj,prop){
            this.$set(this.model[obj],prop, currentValue?currentValue:null);
        },

        getResults: function(page) {

            if (typeof page === 'undefined') {
                page = 1;
            }

            console.log(this.model.investment_type+' mdl-sel '+this.investmentSelector);

            this.investmentSelector = this.model.investment_type!='' ? this.model.investment_type : this.investmentSelector
            var url = this.investmentSelector ? this.routeUrl(this.loadInvestmentsOfTypeUrl, {INVESTMENT_TYPE: this.investmentSelector}) : '';

            // Using vue-resource as an example
            this.$http.get(url+'?page=' + page)
                .then(response => {
                    return response.json();
                }).then(data => {
                this.modelList = data.data;
                this.laravelData = data;
            });
        },

        saveInvestment: function(investment_id){

            // WORKS FOR SAVE AND UPDATE BOTH
            this.validationErrors={};
            this.$set(this.model, 'nominees', this.ifContainsNullThenRemove(this.model.nominees, 'name'));
            if(this.model.investment_type)
            {
                url = investment_id ? this.routeUrl(this.updateUrl, {INVESTMENT_ID: investment_id}) : this.saveUrl;
                //var obj = this.removeEmpty();

                let formData = this.toFormData(this.model);

                for(i in this.file_titles)
                {
                    if(this.file_titles[i].file)
                    {
                        formData.append('image['+i+']', this.file_titles[i].file);
                        formData.append('file_titles['+i+']', this.file_titles[i].title);
                    }
                }

                this.save(url, formData);
            }
            else {
                console.log('Please select investment type first');
            }
        }, //save investment end


        afterSaveOrUpdate: function(response){

            if(response.body.success==1){
                this.$set(this,'file_titles', []);
            }

            /*if(!data)
            {
                //this.$set(this,'validationErrors', {error: ['Some files escaped due to size.']});
                this.EventBus.$emit('flashMessage', [{
                    text: 'Some files escaped due to size.'
                }], 'warning');
            }*/

            if(response.body.success==2 && !response.body.data)
            {
                this.validationErrors = {
                    error:['Files are too large please check your storage space or contact admin.']
                };
            }
        },

        callShowPopUp: function(){
            this.file_titles=[];
            this.modalTitle = 'Add My Finance';
            this.showPopUp();
        },

        formatDate: function(date){
            return this.siteDateFormat(date);
        },

        confirmDelete: function(index){
            this.index=index;
            this.modalTitle="Delete My Finance";
            this.showModal=true;
        },//end of confirmDelete

        deleteInvestment: function(){
            validationErrors={};
            var investment_id = this.modelList[this.index].investment_id;
            var url = investment_id ? this.routeUrl(this.deleteUrl, {INVESTMENT_ID: investment_id}) : '';
            this.remove(url);
        },

        editInvestment: function(params, index){
            this.validationErrors={};
            this.modalTitle = 'Edit My Finance';
            this.edit(this.editUrl, params, index);
            //this.showModal = true;
        },

        afterModelSet: function(data){
            /*
             this method fill values in model for 'mode, nominees, notes' so that it show fields with check or loop
             this method is getting called by mixings edit method if available in methods mixin will call it automatically otherwise it is optional
             */

            var obj = defaultModel();

            this.$set(this.model, 'mode', data.mode ? data.mode : obj.mode);

            this.$set(this.model, 'delete_documents', obj.delete_documents);

            this.$set(this, 'file_titles', []);

            this.$set(this.model, 'delete_nominees', obj.delete_nominees);

        },


        setFinancialAccount: function(modelObj, eve){
            //console.log(eve.target.value, ' - ', modelObj);
            modelObj.financial_account = eve.target.value;

        },
    }

});