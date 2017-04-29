
Vue.component('notifications-list',{
    template:'#nofifylist',
    props:['fetchUrl'],
    data:function(){
        return {
            showModal: false,
            laravelData: {},
            notifications:[]
        };
    },
    created: function(){
        this.getResults();
        },
    methods: {
        getResults(page) {
            if (typeof page === 'undefined') {
                page = 1;
            }

            // Using vue-resource as an example
            this.$http.get(this.fetchUrl + '?page=' + page)
                .then(response => {
                    return response.json();
                }).then(data => {
                this.notifications = data.data;
                this.laravelData = data;
            });
        }
    }
});
