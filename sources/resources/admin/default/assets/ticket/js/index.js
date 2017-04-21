Vue.component('ticket', {
    template:"#ticket-template",
    props:['tickets', 'searchUrl', 'deleteUrl'],
    data: function(){
        return{
            errors: [],
            showModal: false,
            showDeleteModal: false,
            index: '',
            filter: {},
            showFilter: false,
            filterApplied: false
        }
    },
    created: function(){
        document.addEventListener("keydown", (e) => {
            if (this.showModal && e.keyCode == 27) {
                this.showModal=false;
            }
        });
    },
    methods: {
        deleteTicket: function () {

            var ticketId= this.tickets[this.index].ticket_id;
            var url = this.routeUrl(this.deleteUrl, {TICKET: ticketId});

            this.$http.post(url, {}).then(function (response) {
                if(response.body.success){
                    this.tickets.splice(this.index, 1);
                }else{
                    this.$set(this, 'errors', response.body.message);
                }
                this.showModal = false;
                this.showDeleteModal = false;

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },

        deleteConfirmation: function(index){
            this.index = index;
            this.showModal = true;
            this.showDeleteModal =true;
        },
        toggleFilter: function(){
            this.showFilter = !this.showFilter;
        },
        applyFilter:function(){
            if(Object.keys(this.filter).length){
                this.$http.post(this.searchUrl, this.filter).then( (response) => {
                    if(response.body.success){
                        this.tickets = response.body.tickets;
                        this.showFilter = !this.showFilter;
                        this.filterApplied = true;
                    }

                }, (response) => {

                })
            }

        },
        removeFilter:function(field){

            if(field == 'name'){
                delete this.filter.name;
            }else if(field == 'email'){
                delete this.filter.email;
            }

            this.$http.post(this.searchUrl, this.filter).then( (response) => {
                if(response.body.success){
                    this.tickets = response.body.tickets;
                    if(Object.keys(this.filter).length == 0){
                        this.filterApplied = false;
                    }
                }

            }, (response) => {

            })
        }
    }
});