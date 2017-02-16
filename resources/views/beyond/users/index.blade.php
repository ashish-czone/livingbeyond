@extends('frontend.layouts.inner_layout')
@section('content')


<div class="container">
    <h3 class="heading">Details</h3>
    <div id="user-details-grid">
        <div v-if="errors">
            <div v-for="(error,index) in errors">
                <p v-if="error"> @{{ error[0] }}</p>
            </div>
        </div>
        <form method="POST" class="form-group form" @submit.prevent="saveObject">
            <table border="1" class="table table-bordered table-responsive">
                <tbody>
                    <tr>
                        <td>
                            <div>Specify Re-visit Interval</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="7" v-model="user.revisit_interval" />7 Days</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="15" v-model="user.revisit_interval" />15 Days</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="30" v-model="user.revisit_interval" />Monthly</div>
                            <div><input type="radio" name="visit_interval" v-bind:value="90" v-model="user.revisit_interval" />Quarterly</div>

                        </td>
                    </tr>
                <tr>
                    <td>
                        <div>Family Details</div>
                        <div>
                            Spouse Name: <input type="text" name="spouse" v-model="user.spouse" >
                        </div>

                        <div v-for="(childd,index) in user.children">
                            <div>
                                Child Name: <input type="text" v-model="user.children[index].child">
                                <button type="button" @click="removeChild(childd.children_id, index)">X</button>
                            </div>
                        </div>
                        <div>
                            <button @click="add_child" type="button">+ +</button>
                        </div>

                        <div>
                            Father Name: <input type="text" name="father" v-model="user.father">
                        </div>
                        <div>
                            Mother Name: <input type="text" name="mother" v-model="user.mother">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div>Confidants Details</div>

                        <div v-for="(conf,index) in user.confidants">
                            <div>Name:
                                <input type="text" name="confidant_name" v-model="user.confidants[index].name">
                                <button type="button" @click="removeConfidant(conf.confidant_id ? conf.confidant_id : 0 , index)">X</button>
                            </div>
                            <div>
                                Email: <input type="text" name="confidant_email" v-model="user.confidants[index].email">
                            </div>
                            <div>
                                Address: <input type="text" name="confidant_address" v-model="user.confidants[index].address">
                            </div>
                            <div>Phone: <input type="text" name="confidant_phone" v-model="user.confidants[index].phone"></div>
                            <div>Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                            <div>
                                <input type="radio" value="yes" v-model="user.confidants[index].notify_confidant">Yes
                                <input type="radio" value="no" v-model="user.confidants[index].notify_confidant">No
                            </div>
                        </div>


                        <button @click="add_confidant" type="button">+ +</button>
                        <p v-if="errors.confidant">Please fill all the fields</p>
                        <p v-if="!this.user.confidants.length">Atleast one confidant is required</p>
                    </td>
                </tr>
                    <tr>
                        <td>
                           Delivery Of Information Post Death
                            <div><input type="radio" v-model="user.deliver_info_post_death" value="Document_send_via_mail">Complete File Be Sent To The Confidants Over Mail</div>

                            <div><input type="radio" v-model="user.deliver_info_post_death" value="Link_send_for_temp_access">Link To Be Sent To Confidants Over Mail - To Access Through A Temporay Login</div>
                            <p class="errors" v-if="errors.deliver_info_post_death"> @{{ errors.deliver_info_post_death[0] }}</p>
                        </td>
                    </tr>
                <tr><td><button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Submit</button></td></tr>
                </tbody>
            </table>

        </form>

    </div>
</div>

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
                deleteUrl: '{!! route("user.delete") !!}',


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

                    removeChild: function(id = 0, index){
                        //console.log(id,' - ',index);
                        this.user.children.splice(index, 1);

                        if(id)
                        {
                            this.delete_children.push(id);
                        }

                    }, //end of removeChild

                    removeConfidant: function(id = 0, index){
                        //console.log(id,' - ',index);
                        this.user.confidants.splice(index, 1);

                        if(id)
                        {
                            this.delete_confidants.push(id);
                        }
                    }, // removeConfidant

                    saveObject: function(){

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


