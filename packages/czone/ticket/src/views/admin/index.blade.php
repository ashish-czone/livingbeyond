@extends('admin.layouts.default')
@section('content')
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1>
        Manage Tickets
    </h1>
</section>

<!-- Main content -->
<section class="content">

    <div class="row">
        <div class="col-xs-12">

            <!-- /.box -->

            <div class="box" id="tickets-grid">
                
                <div class="box-header">
                  <!--  <h3 class="box-title">Tickets</h3>-->
                    @if(Session::has('message'))
                    <p class="alert {{ Session::get('alert-class', 'alert alert-success') }} js-fadeout-message">{{ Session::get('message') }}</p>
                    @endif
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <table id="ticketList" class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Delete</th>

                        </tr>
                        </thead>
                        <tbody>


                        <tr v-for="(ticket, index) in tickets">
                            <td>@{{ticket.name}}</td>
                            <td>@{{ticket.email}}</td>
                            <td>@{{ticket.message}}</td>
                            <td align="center">
                                <a href="#" @click.prevent="deleteTicket(ticket.edit_url, index)"><i class="fa fa-fw fa-trash-o"></i></a>
                            </td>
                        </tr>

                    </table>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
</section>
@stop

@section('script')
<script>

    new Vue({
        el: '#tickets-grid',
        data: {
            tickets: {!! $tickets !!}
        },
        methods: {
            deleteTicket: function (url, index) {

                this.$http.post(url, {}, function (data) {
                    if(data.success){
                        this.tickets.splice(index, 1);
                    }else{
                        //Show appropriate message in layout
                    }

                })
            }
        }
    })
</script>
@stop