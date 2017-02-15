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
                        <tr><div class="col-md-12"> <h3 class="heading">Details</h3></div></tr>
                        <tr>

                            <td>
                                <div class="text-center"><h4 class=" text-center form-heading-top">Specify Re-visit Interval</h4></div>
                                <div class="radio-inline">
                                    <label>
                                        <input type="radio" name="visit_interval" v-bind:value="7" v-model="user.revisit_interval"/> 7 Days
                                    </label>
                                </div>

                                <div class="radio-inline">
                                    <label>
                                        <input type="radio" name="visit_interval" v-bind:value="15" v-model="user.revisit_interval" /> 15 Days
                                    </label>
                                </div>
                                <div class="radio-inline">
                                    <label>
                                        <input type="radio" name="visit_interval" v-bind:value="30" v-model="user.revisit_interval" /> Monthly
                                    </label>
                                </div>
                                <div class="radio-inline">
                                    <label>
                                        <input type="radio" name="visit_interval" v-bind:value="90" v-model="user.revisit_interval" /> Quarterly
                                    </label>
                                </div>
                                <p class="errors" v-if="errors.revisit_interval"> @{{ errors.revisit_interval[0] }}</p>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top">Family Details</h4></div>
                                <div class="form-group margin-top">
                                    <label class="control-label col-md-2">Spouse Name:</label>
                                    <div class="col-md-10">
                                        <input type="text" name="spouse" v-model="user.spouse"  class="form-control">
                                        <p class="errors" v-if="errors.spouse"> @{{ errors.spouse[0] }}</p>
                                    </div>
                                </div>

                                <div v-for="(child,index) in children" class="form-group">
                                    <label class="control-label col-md-2"> Child Name:</label>
                                    <div class="col-md-10">
                                        <input type="text" v-model="children[index].child" class="form-control">
                                    </div>
                                    <div class="col-md-offset-2 col-md-10">
                                        <button type="button" @click="removeChild(child.id,index)" class="btn btn-default">X</button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-2">
                                        Child Name:
                                    </label>
                                    <div class="col-md-10">
                                        <input type="text" v-model="addChild"  name="child" class="form-control">
                                    </div>
                                    <div class=" col-md-offset-2 col-md-3 margin-top">
                                        <div class="btn-group">
                                            <button @click="add_child" type="button" class="btn btn-default btn-secondary">Add Child Name</button>
                                        </div>
                                    </div>
                                    <label class="control-label col-md-3" v-if="errors.child">Child Name Can't Be Empty</label>
                                </div>


                                <div class="form-group">
                                    <label class="control-label col-md-2">Father Name:</label>
                                    <div class="col-md-10">
                                        <input type="text" name="father" v-model="user.father" class="form-control">
                                    </div>
                                    <p class="errors" v-if="errors.father"> @{{ errors.father[0] }}</p>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-2">Mother Name:</label>
                                    <div class="col-md-10">
                                        <input type="text" name="mother" v-model="user.mother" class="form-control">
                                    </div>
                                    <p class="errors" v-if="errors.mother"> @{{ errors.mother[0] }}</p>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top">Confidants Details</h4></div>

                                <div v-for="(conf,index) in confidants">
                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Name:</label>
                                        <div class="col-md-10">
                                            <input type="text" name="confidant_name" v-model="confidants[index].name" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <button type="button" @click="removeConfidant(conf.id,index)">X</button>
                                        <label class="control-label col-md-2">Email:</label>
                                        <div class="col-md-10">
                                            <input type="text" name="confidant_email" v-model="confidants[index].email" class="form-control">
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="control-label col-md-2">Address:</label>
                                        <div class="col-md-10">
                                            <input type="text" name="confidant_address" v-model="confidants[index].address" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2"> Phone:</label>
                                        <div class="col-md-10">
                                            <input type="text" name="confidant_phone" v-model="confidants[index].phone" class="form-control">
                                        </div>
                                    </div>
                                    <div class="text-center">Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                                    <div class="col-md-offset-2 col-md-10 margin-top">
                                        <input type="radio" value="yes" v-model="confidants[index].notify_confidant" class="btn btn-default"> Yes
                                        <input type="radio" value="no" v-model="confidants[index].notify_confidant" class="btn btn-default"> No
                                    </div>
                                </div>

                                <div class="col-md-offset-2 col-md-10">
                                    <button @click="add_confidant" type="button" class="btn btn-default margin-top"> Add Detail</button>
                                    <p v-if="errors.confidant" class="margin-top">Please fill all the fields</p>
                                    <p v-if="!this.user.confidants.length" class="margin-top">Atleast one confidant is required</p>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="text-center"><h4 class="form-heading-top"> Delivery Of Information Post Death</h4></div>

                                <div class="radio">
                                    <label>
                                        <input type="radio" v-model="user.deliver_info_post_death" value="Document_send_via_mail">Complete File Be Sent To The Confidants Over Mail
                                    </label>
                                </div>

                                <div class="radio">
                                    <label>
                                        <input type="radio" v-model="user.deliver_info_post_death" value="Link_send_for_temp_access">Link To Be Sent To Confidants Over Mail - To Access Through A Temporay Login
                                    </label>
                                </div>
                                <p class="errors" v-if="errors.deliver_info_post_death"> @{{ errors.deliver_info_post_death[0] }}</p>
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


