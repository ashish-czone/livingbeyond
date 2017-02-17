@extends('frontend.layouts.inner_layout')
@section('content')

<section id="login">
    <div class="container">
        <div class="row" id="user-details-grid">
            <?php
            //-- including common side menu
            echo view('users.side_menu');
            //--
            ?>

            <div class="col-md-9">
                <form method="POST" class="form-horizontal" @submit.prevent="saveObject">
                    <table border="1" class="table table-bordered table-responsive">
                        <tbody>
                        <tr><div class="col-md-12"> <h3 class="heading">C-The Users</h3></div></tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Fixed Deposits</h4></div>
                                <div class="form-group margin-top">
                                    <label class="control-label col-md-3">Name of the Bank:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Name of the Bank:</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                        <label class="control-label col-md-3">Certificate/Deposit No:</label>
                                        <div class="col-md-9">
                                            <input type="text" name="Certificate/Deposit No" placeholder="Certificate/Deposit No:" class="form-control">
                                        </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                    </div>
                                </div>
                                <!--
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                                -->

                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Booking" placeholder="Date of Booking:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Maturity:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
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
                                    <label class="control-label col-md-3">Amount:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Amount" placeholder="Amount:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Mode:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Online/Physical</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Mode:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Online/Physical</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Corporate Deposits</h4></div>
                                <div class="form-group margin-top">
                                    <label class="control-label col-md-3">Mode:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>DEMAT/Physical</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Corporate:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Corporate" placeholder="Name of the Corporate:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Certificate/Deposit No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Certificate/Deposit No" placeholder="Certificate/Deposit No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>More than one certificate No & Amount</p>

                                        <button type="button" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Certificate Amount:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Certificate Amount" placeholder="Certificate Amount:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>More than one certificate No & Amount</p>

                                        <button type="button" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <!--
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                                -->

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                   <div class="col-md-9">
                                       <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                   </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Booking" placeholder="Date of Booking:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                  <label class="control-label col-md-3">Date of Maturity:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Bonds/Debentures:</h4></div>
                                <div class="form-group margin-top">
                                    <label class="control-label col-md-3">Mode:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>DEMAT/Physical</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Corporate:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Corporate" placeholder="Name of the Corporate:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Certificate/Deposit No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Certificate/Deposit No" placeholder="Certificate/Deposit No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>More than one certificate No & Amount</p>

                                        <button type="button" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Certificate Amount:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Certificate Amount" placeholder="Certificate Amount:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class=" col-md-offset-3 col-md-9">
                                        <p>More than one certificate No & Amount</p>

                                        <button type="button" class="btn btn-default">Add Detail</button>
                                    </div>
                                </div>
                                <!--
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                                -->

                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Booking" placeholder="Date of Booking:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Maturity:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Nominee updated</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Recurring Deposits</h4></div>
                                <div class="form-group margin-top">
                                    <label class="control-label col-md-3">Name of the Bank:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Name of the Bank:</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Certificate/Deposit No:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Certificate/Deposit No" placeholder="Certificate/Deposit No:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                    </div>
                                </div>
                                <!--
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <label class="checkbox-inline"><input type="checkbox"> YES</label>
                                        <label class="checkbox-inline"><input type="checkbox"> NO</label>
                                    </div>
                                </div>
                                -->

                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Booking:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Booking" placeholder="Date of Booking:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Date of Maturity:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Date of Maturity" placeholder="Date of Maturity:" class="form-control">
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
                                    <label class="control-label col-md-3">Amount:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Amount" placeholder="Amount:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Mode:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Online/Physical</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Mode:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Online/Physical</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Equity Shares – Listed</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Share:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Share" placeholder="Name of the Share:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Deposit Holder:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of Deposit Holder" placeholder="Name of Deposit Holder:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Demat A/c No:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Account No.</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Equity Shares – Privately held in Unlisted Companies</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of the Company:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of the Company:" placeholder="Name of the Company:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Corporate Identification No(CIN):</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Corporate Identification No(CIN)" placeholder="Corporate Identification No(CIN)" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Corporate Identification No(CIN):</label>
                                    <div class="col-md-9">
                                        <input type="text" name="No of Shares Held" placeholder="No of Shares Held:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Share Certificate Nos:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Share Certificate Nos" placeholder="Share Certificate Nos:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Stored At/With:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Account No.</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Mutual Funds</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Name of Fund House:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Name of Fund House:" placeholder="Name of Fund House:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Corporate Identification No(CIN):</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Corporate Identification No(CIN)" placeholder="Corporate Identification No(CIN)" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Corporate Identification No(CIN):</label>
                                    <div class="col-md-9">
                                        <input type="text" name="No of Shares Held" placeholder="No of Shares Held:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Share Certificate Nos:</label>
                                    <div class="col-md-9">
                                        <input type="text" name="Share Certificate Nos" placeholder="Share Certificate Nos:" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Stored At/With:</label>
                                    <div class="col-md-9">
                                        <select class="form-control">
                                            <option>Select Account No.</option>
                                            <option>ABC</option>
                                            <option>DEF</option>
                                            <option>GHI</option>
                                            <option>ADG</option>
                                        </select>
                                    </div>
                                </div>
                            </td>
                        </tr>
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


