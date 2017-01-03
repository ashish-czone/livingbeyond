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

            <div class="box">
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
                            <th style="width: 10px">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Delete</th>

                        </tr>
                        </thead>
                        <tbody>
                       <?php echo view('ticket::admin.lists', compact('tickets'));?>
                        </tfoot>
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
