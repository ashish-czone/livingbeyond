@extends('theme.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('core.users.side_menu');
            //--
            ?>

            <div class="col-md-9">
                <form method="POST" class="form-horizontal" @submit.prevent="saveObject">
                    <table border="1" class="table table-bordered table-responsive">
                        <tbody>
                        <tr><div class="col-md-12"> <h3 class="heading">B-SECOND</h3></div></tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Bank Accounts</h4></div>
                                <div class="form-group margin-top">
                                    <label class="control-label col-md-3">Service Provider Type:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Service Provider Type:</option>
                                            <option>Savings</option>
                                            <option>Current</option>
                                            <option>Overdraft</option>
                                            <option>Cash Credit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name:" placeholder="Name:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Designation:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Designation" placeholder="Designation:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Regulatory Membership No/Code:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Regulatory Membership No/Code" placeholder="Regulatory Membership No/Code:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Firm/Organisation Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Firm/Organisation Name" placeholder="Firm/Organisation Name:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Office Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Office Address" placeholder="Office Address:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Mobile Phone No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Mobile Phone No" placeholder="Mobile Phone No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Fixed Landline No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Fixed Landline No" placeholder="Fixed Landline No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Official Mail ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Official Mail ID" placeholder="Official Mail ID:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Personal Mail ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Personal Mail ID" placeholder="Personal Mail ID:" class="form-control">
                                    </div>
                                </div>
                            </td>
                        <tr>
                            <td>

                                <div class=" col-md-offset-3 col-md-3">
                                    <div class="form-group margin-top">
                                        <button type="submit" class="btn btn-default btn-block js-submit">Submit</button>
                                    </div></div>
                            </td></tr>
                        </tbody>
                    </table>

                </form>
            </div>

        </div>
    </div>
</section>

@stop
@section('script')

<script>
    var app = new Vue({
        el:"#user-details-grid",
        data: {
            user: {!! $user !!},
    children: {!! $user->children !!},
    confidants: {!! $user->confidants !!},
    confidant: {name:'',email:'',address:'',phone:'',notify_confidant:'no'},
    errors: {child:false,confidant:false,father:'',mother:'',spouse:'',deliver_info_post_death:'',revist_interval:''},
    saveUrl: '{!! route("user.store") !!}',
        deleteUrl: '{!! route("user.delete") !!}',
        addChild: '',

    },
    methods: {
        add_child: function(){
            this.errors.child = false;
            if(this.addChild)
            {
                var child = {user_id: {!! $user->id !!},child: this.addChild}
        this.children.push(child);
        this.addChild = '';
        return 0;
    }
    this.errors.child = true;
    }, // end of add child

    add_confidant: function(){
        this.confidants.push(this.confidant);

    }, // end of add confidant method

    saveObject: function(){
        this.user.confidants = this.confidants;
        this.user.children = this.children;

        if(!this.user.confidants.length)
        {
            // atleast one confidant is required
            return false;
        }

        this.$http.post(this.saveUrl, this.user).then(function(response){
            // SUCCESS
            console.log("success= ", response);

            if(response.body.success==1)
            {
                this.user = response.body.user;
                this.confidants = response.body.user.confidants;
                this.children = response.body.user.children;
                this.clearAll();
            }

        }, function(response){
            // FAILUARE
            console.log("failed= ", response);
            this.errors = response.body;

        });
    }, // end of saveObject

    removeChild: function(id, index){
        //console.log(id, '-----', index);
        var data = {id: id, user_id: {!! $user->id !!}, delete: 'child'}
    this.$http.post(this.deleteUrl, data).then(function(response){
        console.log(response);
        if(response.body.success == 1)
        {
            this.children.splice(index, 1);
        }
    }, function(response){
        console.log("Error: ", response);
    });

    }, //end of removeChild

    removeConfidant: function(id, index){

        //console.log(id, '-----', index);
        var data = {id: id, user_id: {!! $user->id !!}, delete: 'confidant'}
    this.$http.post(this.deleteUrl, data).then(function(response){
        console.log(response);
        if(response.body.success == 1)
        {
            this.confidants.splice(index, 1);
        }
    }, function(response){
        console.log("Error: ", response);
    });

    }, // removeConfidant

    clearAll: function(){
        this.confidant.name = ''
        this.confidant.email = ''
        this.confidant.address = ''
        this.confidant.phone = ''
        this.confidant.notify_confidant = 'no'
        this.addChild = ''
        this.errors = {child: false,confidant: false,father: '',mother: '',spouse: '',deliver_info_post_death: '',revist_interval: ''}

    } // end of clearAll

    }// end of methods of vue instance
    });
    //# sourceURL=userpage.js
</script>

@stop
<!-----DOCUMENT END------>


