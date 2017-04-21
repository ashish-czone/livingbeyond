Vue.component('project',{
    template: "#project-template",
    props:['saveUrl','editUrl','updateUrl','createUrl','deleteUrl','projects'],
    data: function(){
        return{
            showModal: false,
            showDeleteModal: false,
            index: '',
            modalTitle: '',
            project: {},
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
        createProject: function(){

            this.$http.get(this.createUrl, {}).then(function (response) {
                if(response.body.success){
                    this.showModal = true;
                    this.modalTitle = 'Add Project';
                    this.project = {};
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },
        saveProject: function(id){
            if(id){
                var url = this.routeUrl(this.updateUrl, {PROJECT: id});
            }else{
                var url = this.saveUrl;
            }

            this.$http.post(url, this.project).then((response) => {
                if(response.body.success){
                    this.showModal = false;
                    if(this.project.id){
                        this.projects[this.index] = response.body.project;
                    }else{
                        this.projects.push(response.body.project);
                    }

                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });
        },
        editProject: function(id, index){
            var url = this.routeUrl(this.editUrl, {PROJECT: id});
            this.index = index;

            this.$http.get(url).then((response) => {
                if(response.body.success){
                    this.modalTitle = 'Edit Project';
                    this.showModal = true;
                    this.project = response.body.project;
                }else{
                    this.$set(this, 'errors', response.body.message);
                }

            }, (response) => {
                // error callback
                this.$set(this, 'errors', response.data);
            });

        },

        deleteProject: function () {

            var projectId= this.projects[this.index].id;
            var url = this.routeUrl(this.deleteUrl, {PROJECT: projectId});

            this.$http.post(url, {}).then(function (response) {
                if(response.body.success){
                    this.projects.splice(this.index, 1);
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
            this.modalTitle = 'Delete Project';
            this.index = index;
            this.showModal = true;
            this.showDeleteModal = true;
        }
    }
});
