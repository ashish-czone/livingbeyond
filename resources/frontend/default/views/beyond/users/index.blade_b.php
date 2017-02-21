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
                        <tr><div class="col-md-12"> <h3 class="heading">HOLDING ACCOUNTS</h3></div></tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Bank Accounts</h4></div>
                                <div class="form-group">
                                    <label class=" control-label col-md-3">Bank Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="bank-name" placeholder="Bank Name:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Branch Address" placeholder="Branch Address:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Contact No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Branch Contact No" placeholder="Branch Contact No:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch Email ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Branch Email ID" placeholder="Branch Email ID:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Account No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Account No" placeholder="Account No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
<label class="control-label col-md-3">Name of Account Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of Account Holder" placeholder="Name of Account Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Account Type:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Account</option>
                                            <option>Savings</option>
                                            <option>Current</option>
                                            <option>Overdraft</option>
                                            <option>Cash Credit</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Branch IFSC Code:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Branch IFSC Code" placeholder="Branch IFSC Code:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                    <p>Joint Account Holders, if any:</p>

<button type="button" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>

                                </div>
                                <p class="errors" v-if="errors.revisit_interval"> @{{ errors.revisit_interval[0] }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top">DEMAT Account</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Depository:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Depository" placeholder="Depository:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Depository Participant (DP) Name:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Depository Participant (DP) Name" placeholder="Depository Participant (DP) Name:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                   <label class="control-label col-md-3">DP ID:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="DP ID" placeholder="DP ID:" class="form-control">
                                    </div>
                                </div>


                                <div class="form-group">
                                   <label class="control-label col-md-3">Demat A/c No:</label>
                                    <div class="col-md-9">
                                        <input  type="text" name="Demat A/c No" placeholder="Demat A/c No:" class="form-control">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Account Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Account Holder" placeholder="Name of the Account Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>Joint Account Holders, if any:</p>

                                        <button type="button" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>

                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top">ONLINE MUTUAL FUND INVESTMENT ACCOUNTS:</h4></div>

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Organisation:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Organisation" placeholder="Name of the Organisation:" class="form-control">
                                    </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-3">Folio No/Investment Account No:</label>
                                        <div class="col-md-9">
                                            <input type="text" name="Folio No/Investment Account No" placeholder="Folio No/Investment Account No:" class="form-control">
                                        </div>
                                    </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top"> LOCKERS/VAULTS</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Bank/Vault Agency:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Bank/Vault Agency" placeholder="Name of the Bank/Vault Agency:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Locker/Vault No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Locker/Vault No" placeholder="Locker/Vault No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Address:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Address" placeholder="Address:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee Updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>

                                <div class="col-md-3">
                                    <div class="form-group">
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


