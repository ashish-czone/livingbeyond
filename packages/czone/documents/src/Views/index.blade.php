@extends('frontend::layouts.default')
@section('content')
<style>
    .modal-mask {
        position: fixed;
        z-index: 9998;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, .5);
        display: table;
        transition: opacity .3s ease;
    }

    .modal-wrapper {
        display: table-cell;
        vertical-align: middle;
    }

    .modal-container {
        width: 300px;
        margin: 0px auto;
        padding: 20px 30px;
        background-color: #fff;
        border-radius: 2px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .33);
        transition: all .3s ease;
        font-family: Helvetica, Arial, sans-serif;
    }

    .modal-header h3 {
        margin-top: 0;
        color: #42b983;
    }

    .modal-body {
        margin: 20px 0;
    }

    .modal-default-button {
        float: right;
    }

    /*
     * The following styles are auto-applied to elements with
     * transition="modal" when their visibility is toggled
     * by Vue.js.
     *
     * You can easily play with the modal transition by editing
     * these styles.
     */

    .modal-enter {
        opacity: 0;
    }

    .modal-leave-active {
        opacity: 0;
    }

    .modal-enter .modal-container,
    .modal-leave-active .modal-container {
        -webkit-transform: scale(1.1);
        transform: scale(1.1);
    }
</style>
<script type="text/x-template" id="modal-template">
    <transition name="modal">
        <div class="modal-mask">
            <div class="modal-wrapper">
                <div class="modal-container">

                    <div class="modal-header">
                        <slot name="header">
                            Delete Contact
                        </slot>
                    </div>

                    <div class="modal-body">
                        <slot name="body">
                            Are you sure want to delete this contact.
                        </slot>
                    </div>

                </div>
            </div>
        </div>
    </transition>
</script>

    <div id="documents-grid">
        <button type="button" class="btn btn-primary btn-flat" style="float: right" @click="showPopUp()">Add New</button>
        <form method="POST" @submit.prevent="">
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Select</th>
                <th>Subscription</th>
                <th>Duration Type</th>
                <th>Type</th>
                <th>Price</th>
                <th></th>
            </tr>
            </thead>
            <tbody>

            <tr>

                <td>testing</td>
                <td>testing</td>
                <td>testing</td>
                <td>testing</td>
                <td>testing</td>
                <td>testing</td>

            </tr>
            </tbody>
        </table>
        </form>

        <!--POPUP CODE START---->
        <modal v-if="showModal">
            <h3 slot="header">@{{ modalTitle }}</h3>

            <div slot="body">


                <form method="POST">

                    <div class="form-group">
                        <label>User</label>
                        <p class="control has-icon has-icon-right">
                            <select name="user_id">
                                <option value="0">Select User</option>
                                <option>

                                </option>
                            </select>
                        </p>
                        <p class="error">Please select an user.</p>
                    </div>

                    <div class="form-group">
                        <label>Phone</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="phone" class="form-control"  value="" >
                        </p>
                        <p class="error">Phone cannot be empty.</p>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="email" class="form-control" value="">
                        </p>
                        <p class="error">Please provide a valid email address.</p>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <p class="control has-icon has-icon-right">
                            <input type="text" name="address" class="form-control" value="">

                        </p>
                        <p class="error">Address cannot be empty.</p>
                    </div>

                    <button class="btn btn-primary" @click.prevent="showModal = false"> Cancel</button>
                    <button type="submit" class="btn btn-primary"> Submit</button>

                </form>


                <div v-if="this.deleteUrl">
                    Are you sure want to delete this contact.

                    <div>
                        <button class="btn btn-primary" @click="showModal = false"> Cancel</button>
                        <button class="btn btn-primary" @click.prevent=""> Ok</button>
                    </div>
                </div>
            </div>
        </modal>
        <!--POPUP CODE END---->
    </div>

@stop

@section('script')

    <script>
        Vue.component('modal', {
            template: '#modal-template'
        })
            new Vue({
                el:"#documents-grid",
                data:{
                    showModal:false,
                    modalTitle:''
                },
                methods:{
                    showPopUp: function(){
                        this.modalTitle="Add Document";
                        this.showModal=true;
                    }
                }
            });

    </script>

@stop