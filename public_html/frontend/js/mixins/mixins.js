function toFormData(obj, form, namespace) {

    /*
     * this method will also remove '' or null values from any key in obj inner/top level
     * */

    let fd = form || new FormData();
    let formKey;

    for(let property in obj) {

        if(obj.hasOwnProperty(property)) {
            if (namespace) {
                formKey = namespace + '[' + property + ']';
            } else {
                formKey = property;
            }

            // if the property is an object, but not a File, use recursivity.
            if (obj[property] instanceof Date) {
                if(obj[property] != null) {
                    fd.append(formKey, obj[property].toISOString());
                }
            }
            else if (typeof obj[property] === 'object' && !(obj[property] instanceof File)) {
                toFormData(obj[property], fd, formKey);
            } else { // if it's a string or a File object
                if(obj[property] != null){
                    fd.append(formKey, obj[property]);
                }

            }
        }
    }

    return fd;
}

function siteDateFormat(date){
    var formatedDate = null;
    if(date){
        var today = new Date(date);
        var dd = today.getDate();
        var mm = today.getMonth()+1;//January is 0!
        var yyyy = today.getFullYear();
        if(dd<10){dd='0'+dd}
        if(mm<10){mm='0'+mm}
        formatedDate = dd+'/'+mm+'/'+yyyy;
    }

    return formatedDate;
}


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

        save: function(url, obj){

            var data = null;
            //var url = id ? this.routeUrl(this.$options.updateUrl, {this.placeHolder: id}) : this.$options.saveUrl;

            data = obj ? obj : this.model;

            this.$http.post(url, data).then((response) => {
                //success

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
                    this.errors = response.body;
                }
                //console.log(document.getElementsByClassName('modal-body')[0].scrollTop);
                document.getElementsByClassName('modal-body')[0].scrollTop=0;
                window.scrollTo(0, 0);
                //document.getElementsByClassName("modal-body").scrollTo(0, 0)
            });
        },
        edit: function(editUrl, params, index){
            this.reset();

            var url = this.routeUrl(editUrl, params);

            this.index = index;
            this.$http.get(url).then((response) => {

                //this.model = response.body.data;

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

