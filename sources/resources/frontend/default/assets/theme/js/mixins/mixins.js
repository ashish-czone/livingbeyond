var gridMixin = {
    created: function(){
        console.log('mixin');
    },
    methods: {
        reset: function(){
            this.$set(this, 'model', this.defaultModel());
            this.errors = {};
        },
        showPopUp: function () {
            this.reset();
            this.showModal=true;
        },

        ifContainsNullThenRemove: function(obj, prop, propname, id){
            //takes an array of objects and remove prop which contains null
            var tmp =   [];
                if(obj instanceof Array)
                {
                    for(inner in obj)
                    {
                        if(obj[inner][prop])
                        {
                           tmp.push(obj[inner])
                        }
                    }
                }
                return tmp;
        },

        save: function(url, obj){

            var data = null;
            //var url = id ? this.routeUrl(this.$options.updateUrl, {this.placeHolder: id}) : this.$options.saveUrl;

            data = obj ? obj : this.model;

            this.$http.post(url, data).then((response) => {
                //success

                //for handling any permission issue thrown by laravel
                if(response.body.message)
                {
                    this.message=response.body.message;
                    this.showModal = false;
                    //window.scrollTo(0, 0);
                    return true;
                }

                if(response.body.success==1)
                {
                    if(parseInt(this.index) >= 0)
                    {
                        //console.log('mixins-save: ', this.index);
                        this.modelList[this.index] = response.body.data;
                        this.index='';
                    }
                    else {
                        this.modelList.push(response.body.data);
                    }

                    this.showModal = false;
                    this.reset();
                }
            }, (response) => {
                //failed
                console.log('failed => ',response);
                if(response.status==422){
                    this.validationErrors = response.body;
                }
                /*document.getElementsByClassName('modal-body')[0].scrollTop=0;
                window.scrollTo(0, 0);*/
            });
        },
        edit: function(editUrl, params, index){
            this.reset();

            var url = this.routeUrl(editUrl, params);

            this.index = index;
            this.$http.get(url).then((response) => {
                //for handling any permission issue thrown by laravel
                if(response.body.message)
                {
                    this.message=response.body.message;
                    this.showModal = false;
                    //window.scrollTo(0, 0);
                    return true;
                }

                this.$set(this, 'model', response.body.data);

                if(typeof this.afterModelSet == 'function')
                {
                    this.afterModelSet(response.body.data);
                }

                this.showModal = true;

            }, (response) => {
                console.log("Error: ", response);
            })

        },

        remove: function(url){

            //console.log(url);
            this.$http.post(url).then((response) => {
                //success

                //for handling any permission issue thrown by laravel
                if(response.body.message)
                {
                    this.message=response.body.message;
                    this.showModal = false;
                    //window.scrollTo(0, 0);
                    return true;
                }

                if(response.body.success==1)
                {
                    this.modelList.splice(this.index, 1);
                    this.index = '';
                    this.showModal = false;
                }
            }, (response) => {
                //failed
                console.log('failed => ', response);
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

        }, //end of add

        removeRow: function (id, index, property) {

            this.model[property].splice(index, 1);
            if(id)
            {
                this.model['delete_'+property].push(id);
            }

        } // end of remove

    }
};

exports.gridMixin = gridMixin;

