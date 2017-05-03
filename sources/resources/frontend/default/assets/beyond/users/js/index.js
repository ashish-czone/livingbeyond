var mixins = require('../../../theme/js/mixins/mixins');
Vue.component('userdetails',{
    template: '#userdetails-template',
    props: ['userData', 'saveUrl', 'user_id', 'revisitIntervals'],
    data: function(){
        return {
            delete_children: [],
            delete_confidants: [],
            errors: {},
            user:this.userData,
            validationErrors:{}
        };
    },
    created: function () {
        if(!this.user.children.length){
            this.add_child();
        }
        if(!this.user.confidants.length){
            this.add_confidant();
        }

        this.$set(this.user,'deliver_info_post_death', this.user.deliver_info_post_death ? this.user.deliver_info_post_death : 'Document_send_via_mail');

    },

    watch: {
        'user.children': function() {
            if(!this.user.children.length){
                this.add_child();
            }
        },
        'user.confidants': function() {
            if(!this.user.confidants.length){
                this.add_confidant();
            }
        }
    },

    methods: {
        ifContainsNullThenRemove: function(obj, prop){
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
        add_child: function(){
            var child = {user_id: this.user_id, child: ''};
            this.user.children.push(child);
            //console.log('child added ', child);
        }, // end of add child

        add_confidant: function(){
            //console.log('user id - ',this.user_id);
            var confidant= {user_id: this.user_id, name: '', email: '', address: '', phone: '', notify_confidant: 'no'};
            this.user.confidants.push(confidant);

        }, // end of add confidant method

        removeChild: function(id, index){
           // console.log(id,' - ',index);
            this.user.children.splice(index, 1);

            if(id)
            {
                this.delete_children.push(id);
            }

        }, //end of removeChild

        removeConfidant: function(id, index){
            //console.log(id,' - ',index);
            this.user.confidants.splice(index, 1);

            if(id)
            {
                this.delete_confidants.push(id);
            }
        }, // removeConfidant

        saveObject: function(){
            this.validationErrors={};

            this.user.delete_children = this.delete_children;
            this.user.delete_confidants = this.delete_confidants;

            //below loop removes empty confidants

            //this.user.confidants=this.ifContainsNullThenRemove(this.user.confidants, 'email');
            tmp =[];
            if(this.user.confidants.length)
            {
                for(ind in this.user.confidants){
                    if(this.user.confidants[ind].name!='' || this.user.confidants[ind].email!='' || this.user.confidants[ind].address!='' || this.user.confidants[ind].phone!=''){
                        tmp.push(this.user.confidants[ind]);
                    }
                }
            }
            this.user.confidants=tmp;
            tmp =[];
            //below loop removes empty children

            if(this.user.children.length)
            {
                for(ind in this.user.children){
                    if(this.user.children[ind].child){
                        tmp.push(this.user.children[ind])
                    }
                }
            }
            this.user.children=tmp;

            this.$http.post(this.saveUrl, this.user).then((response) => {
                // SUCCESS
                console.log("success= ", response);

                if(response.body.success == 1)
                {
                    location.href = response.body.redirectUrl;
                }

            }, (response) => {
                // FAILUARE
                console.log("failed= ", response);

                if(response.status==422){
                    this.validationErrors = response.body;
                }
            });

            if(!this.user.confidants.length)
            {
                //we need to add one empty confidant or children so that confidant add option enables
                this.add_confidant();

            }
            if(!this.user.children.length)
            {
                //we need to add one empty confidant or children so that confidant add option enables
                this.add_child();
            }

            window.scrollTo(0, 0)
        }, // end of saveObject

    }// end of methods of vue instance
});
