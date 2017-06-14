Vue.prototype.routeUrl = function(url, replacements){

    url = url.replace(/\w+/g, function(all) { return replacements[all] || all; });
    return url;
}

Vue.prototype.toFormData = function propToFormData(obj, form, namespace) {

    /*
     * this method will also remove '' or null values from any key in obj inner/top level
     * */

    let fd = form || new FormData();
    let formKey;

    for(let property in obj) {

        //if(obj.hasOwnProperty(property)) {
            if (namespace) {
                formKey = namespace + '[' + property + ']';
            } else {
                formKey = property;
            }

            // if the property is an object, but not a File, use recursivity.
            if (obj[property] instanceof Date) {
                if(obj[property] != null) {
                    fd.append(formKey, this.getDBDateFormat(obj[property]));
                }
            }
            else if (obj[property] != null && typeof obj[property] === 'object' && !(obj[property] instanceof File)) {
                this.toFormData(obj[property], fd, formKey);
            } else { // if it's a string or a File object
                //if(obj[property] != null){
                console.log(property);
                    fd.append(formKey, obj[property] === null? '': obj[property]);
                //}

            }
        //}
    }

    return fd;
}

Vue.prototype.siteDateFormat = function(date){
    var formatedDate = date;
    if(date){
        var dt = new Date(date.split("-").join("/"));
        var dd = dt.getDate();
        var mm = dt.getMonth()+1;//January is 0!
        var yyyy = dt.getFullYear();
        if(dd<10){dd='0'+dd}
        if(mm<10){mm='0'+mm}
        formatedDate = dd+'/'+mm+'/'+yyyy;
    }

    return formatedDate;
}

Vue.prototype.getDBDateFormat = function (date){
    var formatedDate = date;
    if(date){
        var dt = new Date(date);
        var dd = dt.getDate();
        var mm = dt.getMonth()+1;//January is 0!
        var yyyy = dt.getFullYear();
        if(dd<10){dd='0'+dd}
        if(mm<10){mm='0'+mm}
        formatedDate = yyyy+'-'+mm+'-'+dd;
    }

    return formatedDate;
}

Vue.prototype.getEpilogueOfUser=function(userid)
{
    console.log(userid);
}

var eventBus = new Vue({});
Vue.prototype.EventBus = eventBus;

Vue.http.interceptors.push(function(request, next) {

    // modify request
    //request.method = 'POST';


    this.EventBus.$emit('flashMessage', [{
        text: 'Loading please wait...'
    }], 'warning');

    // continue to next interceptor
    next(function(response) {


        this.EventBus.$emit('flashMessage');

        // modify response
        if(response.status==422){
            //Validation errors, nothing needs to be done
        }else if(response.status==401){
            //unauthorized user
            this.EventBus.$emit('flashMessage', [{
                text: response.error
            }], 'warning');

        } else if(response.status==500){

            this.EventBus.$emit('flashMessage', [{
                text: 'Internal server error'
            }], 'danger');

        } else if (response.body.success==1){
            // IF SUCCESS == 1
            msg =   response.body.message ? response.body.message : 'Completed successfully';

            this.EventBus.$emit('flashMessage', [{
                text: msg
            }], 'success');

        } else if(response.body.success==0){
            // IF SUCCESS == 0

            this.EventBus.$emit('flashMessage', [{
                text: response.body.message ?  response.body.message[0] : 'Some thing went wrong'
            }], 'danger');

        } else if(response.body.message){
            // FOR PERMISSION ERROR
            this.EventBus.$emit('flashMessage', [{
                text: response.body.message
            }], 'warning');

            //window.scrollTo(0, 0);

        } else if(response.ok == false){
            this.EventBus.$emit('flashMessage', [{
                text: 'Something went wrong, please try again!'
            }], 'danger');
        }
        //document.getElementsByClassName('modal-body')[0] ? document.getElementsByClassName('modal-body')[0].scrollTop=0 :  '';
        document.getElementsByClassName('modal-body')[0] ? document.getElementsByClassName('modal-body')[0].scrollTop=0 :  window.scrollTo(0, 0);
    });
});


