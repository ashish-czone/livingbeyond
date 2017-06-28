@extends('theme.layouts.inner_layout')
@section('content')

<template id="userdetails-template">
    <div class="row">
        <?php
        //-- including common side menu
        echo view('core.users.side_menu');
        //--
        ?>

        <?php if(!empty(session('success'))){ ?>
            <?php if(session('success')){
                session(['success'=>NULL])
                ?>
                <p>Congratulations, your subscription has been activated.</p>
            <?php } else { ?>
                <p>There was some error in payment.</p>
            <?php } ?>
        <?php } ?>


        <div class="col-md-9">
            <validation-errors :messages="validationErrors"></validation-errors>
            <section class="form-heading">
                <h4 class="text-center">User Detail</h4>
            </section>
            <form method="POST" class="form-horizontal my-finance " @submit.prevent="saveObject">
                <fieldset class="padding-fieldset form-background">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center">
                                    <h4 class="heading">Specify Re-visit Interval</h4>
                                </div>
                                <div class="col-md-12 quarterly">
                                    <div class="form-group">
                                        <label v-for="(interval, index) in revisitIntervals" class="radio-inline" v-bind:for="'lbl'+index">
                                            <input type="radio" v-bind:value="index" v-model="user.revisit_interval" v-bind:id="'lbl'+index" />@{{ interval }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-center"><h4 class="heading">Family Details</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="spousename"> Spouse Name</label>
                                    <div class="col-md-9">
                                        <input type="text" name="spouse" v-model.trim="user.spouse"  class="form-control" id="spousename" placeholder="Spouse Name"/>
                                    </div>
                                </div>

                                <div v-for="(childd,index) in user.children" class="form-group user-detail">
                                    <label v-if="index=='0'" class="control-label col-md-3" for="childname"> Child Name</label>
                                    <div class="col-xs-12 col-sm-12 col-md-9" v-bind:class="[index!='0' ? 'col-md-offset-3' : '']">

                                        <div class="row">

                                            <div class="col-xs-6 col-sm-4 col-md-3" v-if="index=='0'">
                                                <button @click="add_child" type="button" class="btn btn-default btn-block btn-adddetail-radius">
                                                   Add <i class="fa fa-plus" aria-hidden="true"></i>
                                                </button>
                                            </div>

                                            <div class="col-xs-12 col-sm-12 col-md-12">
                                                <div class="input-group">
                                                    <input type="text" v-model.trim="user.children[index].child" class="form-control form-add" placeholder="Child Name"/>
                                                    <span class="input-group-btn">
                                                        <button type="button" @click="removeChild(childd.children_id, index)" class="btn btn-default btn-cancle">
                                                            <i class="fa fa-minus" aria-hidden="true"></i>
                                                        </button>
                                                     </span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="fathername">Father Name</label>
                                    <div class="col-md-9">
                                        <input type="text" name="father" v-model.trim="user.father" class="form-control" id="fathername" placeholder="Father Name"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="mothername">Mother Name </label>
                                    <div class="col-md-9">
                                        <input type="text" name="mother" v-model.trim="user.mother" class="form-control" id="mothername" placeholder="Mother Name"/>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">

                                <div class="text-center"><h4 class="heading">Other Details</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="pancardno">PAN Card No. </label>
                                    <div class="col-md-9">
                                        <input class="form-control " id="pancardno" name="pan" placeholder="PAN Card No.*" type="text" v-model.trim="user.pan"></div></div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="aadharcardno">AADHAAR Card No. </label>
                                    <div class="col-md-9">
                                        <input class="form-control " id="aadharcardno" name="aadhaar" placeholder="AADHAAR Card No.*" type="text" v-model.trim="user.aadhaar"></div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="address">Address</label>
                                    <div class="col-md-9">
                                        <input class="form-control " placeholder="Address" type="text" v-model.trim="user.address" id="address">
                                    </div>

                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="city"></label>
                                    <div class="col-md-3">
                                        <input class="form-control " placeholder="City" type="text" v-model.trim="user.city">
                                    </div>
                                    <div class="col-md-3 finance-top">
                                        <select class="form-control" v-model.trim="user.state">
                                            <option v-bind:value="null">Select State</option>
                                            <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                                            <option value="Andhra Pradesh">Andhra Pradesh</option>
                                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                            <option value="Assam">Assam</option>
                                            <option value="Bihar">Bihar</option>
                                            <option value="Chandigarh">Chandigarh</option>
                                            <option value="Chhattisgarh">Chhattisgarh</option>
                                            <option value="Dadra and Nagar Haveli">Dadra and Nagar Haveli</option>
                                            <option value="Daman and Diu">Daman and Diu</option>
                                            <option value="Delhi">Delhi</option>
                                            <option value="Goa">Goa</option>
                                            <option value="Gujarat">Gujarat</option>
                                            <option value="Haryana">Haryana</option>
                                            <option value="Himachal Pradesh">Himachal Pradesh</option>
                                            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                                            <option value="Jharkhand">Jharkhand</option>
                                            <option value="Karnataka">Karnataka</option>
                                            <option value="Kerala">Kerala</option>
                                            <option value="Lakshadweep">Lakshadweep</option>
                                            <option value="Madhya Pradesh">Madhya Pradesh</option>
                                            <option value="Maharashtra">Maharashtra</option>
                                            <option value="Manipur">Manipur</option>
                                            <option value="Meghalaya">Meghalaya</option>
                                            <option value="Mizoram">Mizoram</option>
                                            <option value="Nagaland">Nagaland</option>
                                            <option value="Orissa">Orissa</option>
                                            <option value="Pondicherry">Pondicherry</option>
                                            <option value="Punjab">Punjab</option>
                                            <option value="Rajasthan">Rajasthan</option>
                                            <option value="Sikkim">Sikkim</option>
                                            <option value="Tamil Nadu">Tamil Nadu</option>
                                            <option value="Tripura">Tripura</option>
                                            <option value="Uttaranchal">Uttaranchal</option>
                                            <option value="Uttar Pradesh">Uttar Pradesh</option>
                                            <option value="West Bengal">West Bengal</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 finance-top">
                                        <input class="form-control " placeholder="Pin" type="text" v-model.trim="user.pin">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="country">Country</label>
                                    <div class="col-md-9">
                                        <select v-model.trim="user.country" id="country" class="form-control" required name="country">

                                            <option value="IND" selected>India</option>
                                        </select>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12"><div class="text-center"><h4 class="heading">Confidants Details</h4></div>
                                <div v-for="(conf,index) in user.confidants" class="form-group multiple-form-bg">
                                   <div class="col-xs-12 col-sm-12 col-md-12 nopadding">
                                        <div class="col-md-offset-2 col-xs-6 col-sm-4 col-md-3 ">
                                                    <span class="input-group-btn" v-if="index=='0'">
                                                <button @click="add_confidant" type="button" class="btn btn-default btn-block btn-adddetail-radius">Add <i class="fa fa-plus" aria-hidden="true"></i></button>
                                            </span>
                                        </div>
                                   </div>

                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="confname">Name</label>
                                        <div class="col-xs-12 col-sm-12 col-md-10">
                                            <div class="row">

                                                    <div class="col-xs-12 col-sm-12 col-md-12">
                                                        <div class="input-group">
                                                            <input type="text" v-model.trim="user.confidants[index].name" class="form-control form-add" id="confname" placeholder="Name:"/>
                                                            <span class="input-group-btn">
                                                    <button type="button" class="btn btn-default btn-cancle pull-right" @click="removeConfidant(conf.confidant_id ? conf.confidant_id : 0 , index)"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                                </span>
                                                        </div>

                                                    </div>



                                            </div>
                                        </div>


                                    </div>
                                    <div class="form-group"><label class="control-label col-md-2" for="confemail">Email</label>
                                        <div class="col-md-10">
                                            <input type="text"  v-model.trim="user.confidants[index].email" class="form-control" id="confemail" placeholder="Email"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="confaddress">Address</label>
                                        <div class="col-md-10">
                                            <input type="text"  v-model.trim="user.confidants[index].address" class="form-control" id="confaddress" placeholder="Address"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <!--<label class="control-label col-md-2" for="address"></label>-->
                                        <div class="col-md-4 col-md-offset-2">
                                            <input class="form-control " placeholder="City" type="text" v-model.trim="user.confidants[index].city">
                                        </div>
                                        <div class="col-md-3 finance-top ">
                                            <input class="form-control " placeholder="State" type="text" v-model.trim="user.confidants[index].state">
                                        </div>
                                        <div class="col-md-3 finance-top">
                                            <input class="form-control " placeholder="Pin" type="text" v-model.trim="user.confidants[index].pin">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="phone"> Phone</label>
                                        <div class="col-md-10">
                                            <input type="text" v-model.trim="user.confidants[index].phone" class="form-control" id="phone" placeholder="Phone"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-offset-2 col-md-10">Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-offset-2 col-md-10">

                                            <label class="radio-inline" v-bind:for="'inputyes'+index">
                                                <input type="radio" value="yes" v-model="user.confidants[index].notify_confidant" v-bind:id="'inputyes'+index"/>  Yes
                                            </label>

                                            <label class="radio-inline" v-bind:for="'inputno'+index">
                                                <input type="radio" value="no" v-model="user.confidants[index].notify_confidant" v-bind:id="'inputno'+index"/> No
                                            </label>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-offset-2 col-md-10 margin-top">
                                <!--<div class="text-center"><h4 class="heading"> Delivery Of Information Post Death</h4></div>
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

                                    </div>



                                </div>-->
                                <div class="form-group">
                                    <div class="col-md-6 nopadding">
                                        <button type="submit" class="btn btn-default btn-flat js-submit">Submit</button>
                                        <a href="{{ route('myProfile') }}" class="btn btn-default cancle-button js-submit">Cancel</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </form>

        </div>

    </div>
</template>

<section id="login">
    <div class="container" id="user-details-grid">
        <userdetails :user-data= '<?php echo json_encode($user) ?>'
                     save-url= '<?php echo route("user.store") ?>'
                     user_id= '<?php echo $user->id ?>'
                     :revisit-intervals='<?php echo json_encode($revisitIntervals); ?>'
        >

        </userdetails>
    </div>
</section>
@stop
@section('script')

<script>
 var app    =  new Vue({
        el:"#user-details-grid",
    });
</script>

@stop
<!-----DOCUMENT END------>


