@extends('frontend::layouts.default')
@section('content')


<div class="container">
    <h3 class="heading">Details</h3>
    <div id="user-details-grid">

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
                            <p class="errors" v-if="errors.revisit_interval"> @{{ errors.revisit_interval[0] }}</p>
                        </td>
                    </tr>
                <tr>
                    <td>
                        <div>Family Details</div>
                        <div>
                            Spouse Name: <input type="text" name="spouse" v-model="user.spouse" >
                            <p class="errors" v-if="errors.spouse"> @{{ errors.spouse[0] }}</p>
                        </div>

                        <div v-for="(child,index) in children">
                            <div>Child Name: <input type="text" v-model="children[index].child"><button type="button" @click="removeChild(child.id,index)">X</button></div>
                        </div>
                        <div>Child Name: <input type="text" v-model="addChild"  name="child"><button @click="add_child" type="button">+ +</button></div>
                        <p v-if="errors.child">Child Name Can`t Be Empty</p>
                        <div>
                            Father Name: <input type="text" name="father" v-model="user.father">
                            <p class="errors" v-if="errors.father"> @{{ errors.father[0] }}</p>
                        </div>

                        <div>
                            Mother Name: <input type="text" name="mother" v-model="user.mother">
                            <p class="errors" v-if="errors.mother"> @{{ errors.mother[0] }}</p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div>Confidants Details</div>

                        <div v-for="(conf,index) in confidants">
                            <div>Name: <input type="text" name="confidant_name" v-model="confidants[index].name"><button type="button" @click="removeConfidant(conf.id,index)">X</button></div>
                            <div>Email: <input type="text" name="confidant_email" v-model="confidants[index].email"></div>
                            <div>Address: <input type="text" name="confidant_address" v-model="confidants[index].address"></div>
                            <div>Phone: <input type="text" name="confidant_phone" v-model="confidants[index].phone"></div>
                            <div>Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                            <div><input type="radio" value="yes" v-model="confidants[index].notify_confidant">Yes <input type="radio" value="no" v-model="confidants[index].notify_confidant">No</div>
                        </div>

                        <div>Name: <input type="text"  v-model="confidant.name"></div>
                        <div>Email: <input type="text"  v-model="confidant.email"></div>
                        <div>Address: <input type="text"  v-model="confidant.address"></div>
                        <div>Phone: <input type="text"  v-model="confidant.phone"></div>
                        <div>Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                        <div><input type="radio" value="yes" v-model="confidant.notify_confidant" name="notify_confidant">Yes <input type="radio" value="no"  v-model="confidant.notify_confidant">No</div>
                        <button @click="add_confidant" type="button">+ +</button>
                        <p v-if="errors.confidant">Please fill all the fields</p>
                        <p v-if="!this.user.confidants.length">Atleast one confidant is required</p>
                    </td>
                </tr>
                    <tr>
                        <td>
                           Delivery Of Information Post Death
                            <div><input type="radio" v-model="user.deliver_info_post_death" value="Document_send_via_mail">Complete File Be Sent To The Confidants Over Mail</div>

                            <div><input type="radio" v-model="user.deliver_info_post_death" value="Link_send_to_temp_access">Link To Be Sent To Confidants Over Mail - To Access Through A Temporay Login</div>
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
                children: {!! $user->children !!},
                confidants: {!! $user->confidants !!},
                confidant: {name:'',email:'',address:'',phone:'',notify_confidant:'no'},
                errors: {child:false,confidant:false,father:'',mother:'',spouse:'',deliver_info_post_death:'',revist_interval:''},
                saveUrl: '{!! route("user.store") !!}',
                editUrl: '{!! route("user.edit", ["user_id"=>$user->id]) !!}',
                deleteUrl: '{!! route("user.delete") !!}',
                updateUrl: '{!! route("user.update", ["user_id"=>$user->id]) !!}',
                addChild: '',

        },
        methods: {
                add_child: function(){
                    this.errors.child = false;
                    if(this.addChild)
                    {
                        var child={user_id:{!! $user->id !!},child:this.addChild}
                        this.children.push(child);
                        this.addChild='';
                        return 0;
                    }
                    this.errors.child = true;
                }, // end of add child

            add_confidant: function(){
                this.errors.confidant=false;
                if(this.confidant.name && this.confidant.email && this.confidant.address && this.confidant.phone)
                {
                    var confidant={user_id:{!! $user->id !!}, name:this.confidant.name, email:this.confidant.email, address:this.confidant.address, phone:this.confidant.phone, notify_confidant:this.confidant.notify_confidant}
                    this.confidants.push(confidant);
                    this.confidant.name = ''
                    this.confidant.email = ''
                    this.confidant.address = ''
                    this.confidant.phone = ''
                    this.confidant.notify_confidant = 'no'
                    return 0;
                }
                this.errors.confidant=true;
            }, // end of add confidant method

            saveObject: function(){
                this.user.confidants = this.confidants;
                this.user.children = this.children;

                if(!this.user.confidants.length)
                {
                    // atleast one confidant is required
                    return false;
                }

                this.$http.post(this.saveUrl,this.user).then(function(response){
                    // SUCCESS
                    console.log("success= ",response);

                    if(response.body.success==1)
                    {
                        this.user = response.body.user;
                        this.confidants = response.body.user.confidants;
                        this.children = response.body.user.children;
                        this.clearAll();
                    }

                }, function(response){
                    // FAILUARE
                    console.log("failed= ",response);
                    this.errors = response.body;

                });
            }, // end of saveObject

            removeChild: function(id, index){
                //console.log(id, '-----', index);
                var data = {id:id, user_id: {!! $user->id !!}, delete: 'child'}
                this.$http.post(this.deleteUrl,data).then(function(response){
                    console.log(response);
                    if(response.body.success==1)
                    {
                        this.children.splice(index, 1);
                    }
                }, function(response){
                    console.log("Error: ", response);
                });

            }, //end of removeChild

            removeConfidant: function(id, index){

                //console.log(id, '-----', index);
                var data = {id:id, user_id: {!! $user->id !!}, delete: 'confidant'}
                this.$http.post(this.deleteUrl,data).then(function(response){
                    console.log(response);
                    if(response.body.success==1)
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
                this.errors = {child:false,confidant:false,father:'',mother:'',spouse:'',deliver_info_post_death:'',revist_interval:''}

            } // end of clearAll

        }// end of methods of vue instance
    });
    //# sourceURL=userpage.js
</script>

@stop
<!-----DOCUMENT END------>


