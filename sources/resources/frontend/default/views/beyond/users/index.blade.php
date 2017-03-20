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
             <?php if(!empty($response['success'])){ ?>
            <?php if($response['success']){ ?>
                <p>Congratulations, your subscription has been activated.</p>
            <?php } else { ?>
                <p>There was some error in payment.</p>
                <p>Error Code : {{ $response['message'] }}</p>
            <?php } ?>
            <?php } ?>


            <div class="col-md-9">
                <section class="form-heading">
                    <h4 class="text-center">User Detail </h4>
                </section>

                <form method="POST" class="form-horizontal" @submit.prevent="saveObject">
                    <fieldset class="padding-fieldset form-background">
                        <div v-if="errors" class="row">
                            <div v-for="(error,index) in errors">
                                <p v-if="error" class="alert alert-danger"> @{{ error[0] }}
                                    <a href="#" data-dismiss="alert" class="close">×</a>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="text-center">
                                        <h4 class="heading">Specify Re-visit Interval</h4>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="radio-inline" for="sevendays">
                                                <input type="radio" name="visit_interval" v-bind:value="7" v-model="user.revisit_interval" id="sevendays" />7 Days
                                            </label>
                                            <label class="radio-inline" for="Fifteendays">
                                                <input type="radio" name="visit_interval" v-bind:value="15" v-model="user.revisit_interval"  id="Fifteendays"/>15 Days
                                            </label>
                                            <label class="radio-inline" for="monthly">
                                                <input type="radio" name="visit_interval" v-bind:value="30" v-model="user.revisit_interval" id="monthly" />Monthly
                                            </label>
                                            <label class="radio-inline" for="quarterly">
                                                <input type="radio" name="visit_interval" v-bind:value="90" v-model="user.revisit_interval" id="quarterly" /> Quarterly
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="text-center"><h4 class="heading">Family Details</h4></div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="spousename"> Spouse Name:</label>
                                        <div class="col-md-10">
                                            <input type="text" name="spouse" v-model="user.spouse"  class="form-control" id="spousename" placeholder="Spouse Name:"/>
                                        </div>
                                    </div>

                                    <div v-for="(childd,index) in user.children" class="form-group">

                                        <div class="col-md-offset-2 col-md-10">
                                            <div class="input-group">
                                                <input type="text" v-model="user.children[index].child" class="form-control form-add" placeholder="Child Name:"/>
                                                <span class="input-group-btn"><button type="button" @click="removeChild(childd.children_id, index)" class="btn btn-default btn-cancle"><i class="fa fa-minus" aria-hidden="true"></i></button></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="childname"> Child Name:</label>
                                        <div class="col-md-10">
                                            <div class="input-group">
                                                <input type="text" name="multiple[]" class="form-control form-add" id="childname" placeholder="Child Name:"/>
						<span class="input-group-btn"><button @click="add_child" type="button" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i>
                            </button></span>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="fathername">Father Name:</label>
                                        <div class="col-md-10">
                                            <input type="text" name="father" v-model="user.father" class="form-control" id="fathername" placeholder="Father Name:"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="mothername">Mother Name: </label>
                                        <div class="col-md-10">
                                            <input type="text" name="mother" v-model="user.mother" class="form-control" id="mothername" placeholder="Mother Name:"/>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12"><div class="text-center"><h4 class="heading">Confidants Details</h4></div>

                                    <div v-for="(conf,index) in user.confidants" class="form-group multiple-form-bg">
                                        <div class="form-group">
                                        <label class="control-label col-md-2" for="name">Name:</label>
                                        <div class="col-md-10">
                                            <div class="input-group">
                                                <input type="text" name="confidant_name" v-model="user.confidants[index].name" class="form-control form-add" id="name" placeholder="Name:"/>
                                            <span class="input-group-btn">
                                                <button type="button" class="btn btn-default btn-cancle pull-right" @click="removeConfidant(conf.confidant_id ? conf.confidant_id : 0 , index)"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                            </span>
                                            </div>
                                        </div>
                                        </div>
                                        <div class="form-group"><label class="control-label col-md-2" for="email">Email:</label>
                                            <div class="col-md-10">
                                                <input type="text" name="confidant_email" v-model="user.confidants[index].email" class="form-control" id="email" placeholder="Email:"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-2" for="address">Address:</label>
                                            <div class="col-md-10">
                                                <input type="text" name="confidant_address" v-model="user.confidants[index].address" class="form-control" id="address" placeholder="Address:"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-2" for="phone"> Phone:</label>
                                            <div class="col-md-10">
                                                <input type="text" name="confidant_phone" v-model="user.confidants[index].phone" class="form-control" id="phone" placeholder="Phone:"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-offset-2 col-md-10">Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-offset-2 col-md-10">
                                                <label class="radio-inline" for="inputyes">
                                                    <input type="radio" value="yes" name="radioy" v-model="user.confidants[index].notify_confidant" id="inputyes"/> Yes
                                                </label>
                                                <label class="radio-inline" for="inputno">
                                                    <input type="radio" name="radioy" value="no" v-model="user.confidants[index].notify_confidant" id="inputno"/> No
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                <div class="text-center"><h4 class="heading"> Delivery Of Information Post Death</h4></div>
                                <div class=" col-md-offset-2 col-md-10">
                                    <div class="form-group">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" v-model="user.deliver_info_post_death" value="Document_send_via_mail">
                                                Complete File Be Sent To The Confidants Over Mail
                                            </label>
                                        </div>
                                    </div>


                                        <div class="form-group">
                                            <div class="radio">
                                                <label class="radio">
                                                    <input type="radio" v-model="user.deliver_info_post_death" value="Link_send_for_temp_access"/>
                                                    Link To Be Sent To Confidants Over Mail - To Access Through A Temporay Login
                                                </label>
                                            </div>
                                            <p class="errors" v-if="errors.deliver_info_post_death"> @{{ errors.deliver_info_post_death[0] }}</p>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-md-3 nopadding">
                                                <button type="submit" class="btn btn-default btn-block btn-flat js-submit margint-top">Submit</button>
                                            </div>
                                        </div>


                                </div>
                                </div>
                            </div>
                        </div>
</fieldset>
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
                delete_children: [],
                delete_confidants: [],
                errors: {},
                saveUrl: '{!! route("user.store") !!}',
        },
        created: function () {
            this.add_confidant();
        },
        methods: {
                    add_child: function(){
                        var child = {user_id: {!! $user->id !!}, child: ''};
                        this.user.children.push(child);
                    }, // end of add child

                    add_confidant: function(){

                        var confidant= {user_id: {!! $user->id !!}, name: '', email: '', address: '', phone: '', notify_confidant: 'no'};
                        this.user.confidants.push(confidant);

                    }, // end of add confidant method

                    removeChild: function(id, index){
                        //console.log(id,' - ',index);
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

                        if(!this.user.confidants.length)
                        {
                            // atleast one confidant is required
                            return false;
                        }

                        this.$http.post(this.saveUrl, this.user).then(function(response){
                            // SUCCESS
                            console.log("success= ", response);

                            if(response.body.success == 1)
                            {
                                this.user = response.body.user;
                            }

                        }, function(response){
                            // FAILUARE
                            console.log("failed= ", response);
                            this.errors = response.body;

                        });
                    }, // end of saveObject

        }// end of methods of vue instance
    });
    //# sourceURL=userpage.js
</script>

@stop
<!-----DOCUMENT END------>


