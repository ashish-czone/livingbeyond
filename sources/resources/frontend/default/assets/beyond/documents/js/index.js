
Vue.component('documents', {
        template:'#documents-template',

        props: ['path', 'fetchUrl', 'shareUrl', 'downloadUrl', 'saveUrl', 'updateUrl', 'deleteUrl', 'editUrl', 'documentTypes', 'image', 'investmentsDocType', 'theEpilogueLetter'],
        data: function(){
            return {
               // path: '',
                errors: {type: '', title: '', file: ''},
                formData: new FormData(),
                document: {epilogue: 'no', type: '', title: '', file_path: ''},
                index: '',
                showModal: false,
                modalTitle: '',
                message: '',
                share: {media_id:0, watermark:'',email:''},
                previewImage:'',
                laravelData: {},
                documents: [],
                validationErrors: {},
                document_download_url:''
            };
        },

        created: function(){
            //console.log(this.path);
            //console.log(this.documents);
            this.getResults();

            document.addEventListener("keydown", (e) => {
                if (this.showModal && e.keyCode == 27) {
                    this.showModal=false;
                }
            });

        },

        methods:{

            checkType:function(){
                if(this.document.type==this.theEpilogueLetter)
                {
                    this.document.title =   "The Epilogue Letter";
                    this.document.epilogue  =   'yes';
                }
                else {
                    this.document.title =   "";
                    this.document.epilogue  =   'no';
                }
            },

            getSrc: function(doc){
                //this method is getting used in index.php where table is preparing
                return doc.thumbnails?doc.thumbnails.SMALL_IMAGE:doc.file_path;


            },

            getResults(page) {
                if (typeof page === 'undefined') {
                    page = 1;
                }

                // Using vue-resource as an example
                this.$http.get(this.fetchUrl+'?page=' + page)
                    .then(response => {
                        return response.json();
                    }).then(data => {
                        this.documents = data.data;
                        this.laravelData = data;
                });
            },

            checkDownloadCookie: function() {

                if (this.getCookie("downloadStarted") != 0) {
                    clearInterval(this.interval);
                    this.EventBus.$emit('flashMessage');
                    this.delete_cookie('downloadStarted');
                }
                else{
                    this.setCookie('downloadStarted', 0, 300);
                }
            },

            setCookie:function(name, value, expiracy) {
                var exdate = new Date();
                exdate.setTime(exdate.getTime() + expiracy * 10);
                var c_value = escape(value) + ((expiracy == null) ? "" : "; expires=" + exdate.toUTCString());
                document.cookie = name + "=" + c_value + '; path=/';
            },

            delete_cookie:function(name) {
                document.cookie = name + '=;expires=Thu, 01 Jan 1970 00:00:01 GMT;';
            },

            getCookie:function(name) {
                var i, x, y, ARRcookies = document.cookie.split(";");
                for (i = 0; i < ARRcookies.length; i++) {
                    x = ARRcookies[i].substr(0, ARRcookies[i].indexOf("="));
                    y = ARRcookies[i].substr(ARRcookies[i].indexOf("=") + 1);
                    x = x.replace(/^\s+|\s+$/g, "");
                    if (x == name) {
                        return y ? decodeURI(unescape(y.replace(/\+/g, ' '))) : y; //;//unescape(decodeURI(y));
                    }
                }
            },

            download: function () {

                this.validationErrors={};
                //var url = this.routeUrl(this.downloadUrl, {DOCUMENT: this.document.document_id});
                this.document_download_url = this.routeUrl(this.downloadUrl, {DOCUMENT: this.document.document_id});

                this.setCookie('downloadStarted', 0, 300); //Expiration could be anything... As long as we reset the value
                this.interval   =  setInterval(this.checkDownloadCookie, 25);
                this.EventBus.$emit('flashMessage', [{
                    text: 'Please wait for the download to begin'
                }], 'warning');

                Vue.nextTick(function () {
                    document.getElementById('shareForm').submit();
                });


                /*this.$http.get(url+"?watermark="+this.share.watermark, this.share).then((response)=>{
                    //success
                    //console.log('success: ', response);
                    if(response.body.success)
                    {
                        //var path = response.body.attachment.dirname+"/"+response.body.attachment.basename;
                        var path = response.body.attachment;
                        document.getElementById('my_iframe').src = url+"?path="+path;
                        this.clearProps();
                    }
                }, (response)=>{
                    //fail
                    if(response.status==422){
                        this.validationErrors=response.data;
                    }
                    //console.log('fail: ', response);
                });*/
            },

            mailIt: function(){
                // method to mail document
               this.errors={};
                var url = this.routeUrl(this.shareUrl, {DOCUMENT: this.document.document_id});

                this.$set(this.share, 'media_id', this.document.media_id)
                //console.log('url: ',url);
                this.$http.post(url, this.share).then((response)=>{
                    //success
                    //console.log('success: ', response);
                    if(response.body.success)
                    {
                        //this.$set(this.document,'file_path', response.body.attachment.encoded);
                        console.log('Please check inbox');
                        this.clearProps();
                    }
                }, (response)=>{
                    //fail
                    if(response.status==422){
                        this.validationErrors=response.data;
                    }
                    //console.log('fail: ', response);
                });
            },

            showShare: function(index){
                //console.log(index , this.documents[index]);
                this.$set(this, 'document', this.documents[index]);
                this.modalTitle='Share Document';
                this.showModal=true;
            },
            showPopUp: function(){

                //console.log(this.documentTypes);
                this.clearProps()
                this.modalTitle="Add Document";
                this.showModal=true;
                this.document={epilogue: 'no', type: '', title: '', file_path: ''};
                this.errors={type:'',title:'',file:''};
            },//end of showPopUp

            close: function () {
                this.showModal    =   false;
            },

            editDocument: function(id, index){
                this.clearProps();
                this.modalTitle="Edit Document";
                var url = this.routeUrl(this.editUrl, {DOCUMENT: id});
                //console.log(url);
                this.index = index;
                if(url!='')
                {

                    this.$http.get(url).then((response)=>{
                        //success

                        if(response.body.success)
                        {
                            this.document=response.body.document;

                            this.showModal = true;

                        }else{
                            console.log("Error",response);
                        }
                        //console.log('success',response);

                    },(response)=>{
                        //failed
                        if(response.status==422){
                            this.validationErrors=response.data;
                        }
                        console.log('fail',response);
                    });

                }
//console.log(this.deleteUrl);

            },//end of editDocument

            confirmDelete: function(index){
                this.index=index;
                this.modalTitle="Delete Document";
                this.showModal=true;


            },//end of confirmDelete

            deleteDocument: function(){
                var id= this.documents[this.index].document_id;
                var url = this.routeUrl(this.deleteUrl, {DOCUMENT: id});
                console.log(url);

                this.$http.post(url).then((response)=>{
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
                        this.documents.splice(this.index, 1);
                        this.clearProps()
                    }else{
                        console.log("Error",response);
                    }
                    //console.log('success',response);

                },(response)=>{
                    //failed
                    if(response.status==422){
                        this.validationErrors=response.data;
                    }
                    console.log('fail',response);
                });


//console.log(this.deleteUrl);
            },//end of deleteDocument

            saveDocument: function(id){

                this.validationErrors={};
                for(var i in this.document){
                    if(i!='file_path')
                        this.formData.append(i, this.document[i]);
                }

                var url = id ? this.routeUrl(this.updateUrl, {DOCUMENT: id}) : this.saveUrl;


                this.$http.post(url,this.formData).then(function(response){
                    //console.log('success: ',response);
                    //  SUCCESS

                    if(response.body.success==1)
                    {
                        if(this.document.document_id)
                        {
                            //console.log(response.body.document, this.documents[this.index]);
                            this.documents[this.index] = response.body.document;
                            this.clearProps()
                        }
                        else
                        {
                            //this.documents.push(response.body.document);
                            this.clearProps()
                            this.getResults();
                        }

                    }
                },function(response){

                    //  FAILED
                    if(response.status==422){
                        this.validationErrors=response.data;
                    }

                    console.log('error: ',response);
                });
            },//end of saveDocument

            onFileChange:function(e) {
                var files = e.target.files || e.dataTransfer.files;
                if (!files.length)
                {
                    return false;
                }
                this.formData.append('file', files[0]);
                if(files[0].type.match('image.*'))
                {
                    this.createImage(files[0]);
                }

            },// end of on file change method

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
                this.formData.delete('file');
                var imgTextboxes = document.getElementsByClassName('choose');
                for (index in imgTextboxes){
                    imgTextboxes[index].value='';
                }
            },

            clearProps: function()
            {
                this.document_download_url="#";
                this.share= {media_id:0, watermark:'',email:''}
                this.showModal = false
                this.formData=new FormData()
                this.document={epilogue: 'no', type: '', title: '', file_path: ''}
                this.errors={type:'',title:'',file:''}
                index:''
                this.modalTitle=''
                this.message=''
                this.previewImage=''
                this.validationErrors={};
            }// end of clearprops
        }//end of methods
    });

