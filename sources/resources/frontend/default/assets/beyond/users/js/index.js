Vue.component('userdetails',{
    template: '#userdetails-template',
    props: ['userData', 'saveUrl', 'user_id'],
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
    },
    methods: {
        add_child: function(){
            var child = {user_id: this.user_id, child: ''};
            this.user.children.push(child);
            console.log('child added ', child);
        }, // end of add child

        add_confidant: function(){
            //console.log('user id - ',this.user_id);
            var confidant= {user_id: this.user_id, name: '', email: '', address: '', phone: '', notify_confidant: 'no'};
            this.user.confidants.push(confidant);

        }, // end of add confidant method

        removeChild: function(id, index){
            console.log(id,' - ',index);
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
            this.errors={}

            this.user.delete_children = this.delete_children;
            this.user.delete_confidants = this.delete_confidants;

            //below loop removes empty confidants
            if(this.user.confidants.length)
            {
                for(ind in this.user.confidants){
                    if(this.user.confidants[ind].name=='' && this.user.confidants[ind].email=='' && this.user.confidants[ind].address=='' && this.user.confidants[ind].phone==''){
                        this.removeConfidant(this.user.confidants[ind].confidant_id, ind);
                    }
                }
            }

            //below loop removes empty children
            if(this.user.children.length)
            {
                for(ind in this.user.children){
                    if(this.user.children[ind].child==''){
                        this.removeChild(this.user.children[ind].children_id, ind);
                    }
                }
            }

            this.$http.post(this.saveUrl, this.user).then((response) => {
                // SUCCESS
                console.log("success= ", response);

                if(response.body.success == 1)
                {
                    this.$set(this, 'user', response.body.user);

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
