var gridMixin = {
    created: function(){
        console.log('mixin');
    },
    methods: {
        reset: function(){
            this.model = $.extend({}, {}, this.defaultModel);
        },
        showPopUp: function () {
            this.errors={};
            this.reset();
            this.modalTitle = 'Add Account';
            this.showModal=true;

        },

        save: function(url, obj){
            this.errors = {};
            //reset errors
            var data = null;
            //var url = id ? this.routeUrl(this.$options.updateUrl, {this.placeHolder: id}) : this.$options.saveUrl;

           data = obj ? obj : this.model;

            console.log('mixin-save: ', data);

            this.$http.post(url, data).then((response) => {
                //success
                console.log('success => ',response);
                if(response.body.success==1)
                {
                    if(parseInt(this.index) >= 0)
                    {
                        this.modelList[this.index] = response.body.data;
                        this.index='';
                    }
                    else {
                        this.modelList.push(response.body.data);
                    }

                    this.showModal = false;
                }
            }, (response) => {
                //failed
                console.log('failed => ',response);
                this.errors = response.body;
                window.scrollTo(0, 0);
            });
        },
        edit: function(editUrl, params, index){
            this.reset();
            this.errors = {};

            var url = this.routeUrl(editUrl, params);

            this.index = index;
            this.$http.get(url).then((response) => {

                //this.model = response.body.data;
                if(typeof this.afterEdit == 'function')
                {
                    this.afterEdit(response.body.data);
                }
                else {
                    this.$set(this, 'model', response.body.data);
                }

                this.showModal = true;

            }, (response) => {
                console.log("Error: ", response);
            })

        },

        remove: function(url){

            console.log(url);
            this.$http.post(url).then((response) => {
                //success
                console.log('success => ', response);
                if(response.body.success==1)
                {
                    this.modelList.splice(this.index, 1);
                    this.index = '';
                    this.showModal = false;
                }
            }, (response) => {
                //failed
                console.log('failed => ', response);
                errors = response.body;
            });
        },

        addRow: function (property, valueToPush) {

            if(!this.model[property])
            {
                this.$set(this.model, property, [valueToPush]);
            }
            else {
                this.model[property].push(valueToPush);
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
};

