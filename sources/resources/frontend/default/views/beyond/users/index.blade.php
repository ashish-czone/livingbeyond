@extends('theme.layouts.inner_layout')
@section('content')

<template id="userdetails-template">
    <div class="row">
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
                <h4 class="text-center">User Detail</h4>
            </section>

            <form method="POST" class="form-horizontal" @submit.prevent="saveObject">
                <validation-errors :messages="validationErrors"></validation-errors>
                <fieldset class="padding-fieldset form-background">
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

                                <div class="form-group">
                                    <label class="control-label col-md-2" for="childname"> Child Name:</label>
                                    <div class="col-md-10">
                                        <div class="input-group">
                                            <input type="text" class="form-control form-add" placeholder="Child Name:"/>
                                                <span class="input-group-btn">

                                                    <button @click="add_child" type="button" class="btn btn-default btn-adddetail"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                </span>
                                        </div>
                                    </div>
                                </div>

                                <div v-for="(childd,index) in user.children" class="form-group">

                                            <div class="col-md-offset-2 col-md-10">
                                                <div class="input-group">
                                                    <input type="text" v-model="user.children[index].child" class="form-control form-add" placeholder="Child Name:"/>
                                                    <span class="input-group-btn">
                                                <button type="button" @click="removeChild(childd.children_id, index)" class="btn btn-default btn-cancle"><i class="fa fa-minus" aria-hidden="true"></i></button>

                                            </span>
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
                            <div class="col-md-12">

                                <div class="text-center"><h4 class="heading">Other Details</h4></div>
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="pancardno">PAN Card No. :</label>
                                    <div class="col-md-9">
                                        <input class="form-control " id="pancardno" name="pan" placeholder="PAN Card No.*" type="text" v-model="user.pan"></div></div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="aadharcardno">AADHAAR Card No. :</label>
                                    <div class="col-md-9">
                                        <input class="form-control " id="aadharcardno" name="aadhaar" placeholder="AADHAAR Card No.*" type="text" v-model="user.aadhaar"></div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="address">Address:</label>
                                    <div class="col-md-9">
                                        <input class="form-control " placeholder="Address" type="text" v-model="user.address" id="address">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3" for="address"></label>
                                    <div class="col-md-3">
                                        <input class="form-control " placeholder="City" type="text" v-model="user.city">
                                    </div>
                                    <div class="col-md-3">
                                        <input class="form-control " placeholder="State" type="text" v-model="user.state">
                                    </div>
                                    <div class="col-md-3">
                                        <input class="form-control " placeholder="Pin" type="text" v-model="user.pin">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12"><div class="text-center"><h4 class="heading">Confidants Details</h4></div>

                                <div  class="form-group multiple-form-bg">

                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="name">Name:</label>
                                        <div class="col-md-10">
                                            <div class="input-group">
                                                <input type="text" class="form-control form-add" id="name" placeholder="Name:"/>
                                                <span class="input-group-btn">

                                                    <button type="button" class="btn btn-default btn-adddetail pull-right" @click="add_confidant"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                            </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group"><label class="control-label col-md-2" for="email">Email:</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="email" placeholder="Email:"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="address">Address:</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="address" placeholder="Address:"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="phone"> Phone:</label>
                                        <div class="col-md-10">
                                            <input type="text" class="form-control" id="phone" placeholder="Phone:"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-offset-2 col-md-10">Whether A Informatry Mail Should Be Sent To Confidants Regarding Their Addition</div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-md-offset-2 col-md-10">

                                            <label class="radio-inline" for="inputyes">
                                                <input type="radio" name="testing" value="yes" id="inputyes"/>  Yes
                                            </label>

                                            <label class="radio-inline" for="inputno">
                                                <input type="radio" name="testing" value="no" id="inputno"/> No
                                            </label>
                                        </div>
                                    </div>

                                </div>

                                <div v-for="(conf,index) in user.confidants" class="form-group multiple-form-bg">
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="name">Name:</label>
                                        <div class="col-md-10">
                                            <div class="input-group">
                                                <input type="text" v-model="user.confidants[index].name" class="form-control form-add" id="name" placeholder="Name:"/>
                                                <span class="input-group-btn">
                                                <button type="button" class="btn btn-default btn-cancle pull-right" @click="removeConfidant(conf.confidant_id ? conf.confidant_id : 0 , index)"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                            </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group"><label class="control-label col-md-2" for="email">Email:</label>
                                        <div class="col-md-10">
                                            <input type="text"  v-model="user.confidants[index].email" class="form-control" id="email" placeholder="Email:"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="address">Address:</label>
                                        <div class="col-md-10">
                                            <input type="text"  v-model="user.confidants[index].address" class="form-control" id="address" placeholder="Address:"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="control-label col-md-2" for="phone"> Phone:</label>
                                        <div class="col-md-10">
                                            <input type="text" v-model="user.confidants[index].phone" class="form-control" id="phone" placeholder="Phone:"/>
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
                                            <button type="submit" class="btn btn-default btn-flat js-submit margint-top">Submit</button>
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
</template>

<section id="login">
    <div class="container" id="user-details-grid">
        <userdetails :user-data= '<?php echo json_encode($user) ?>'
                     save-url= '<?php echo route("user.store") ?>'
                     user_id= '<?php echo $user->id ?>'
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


