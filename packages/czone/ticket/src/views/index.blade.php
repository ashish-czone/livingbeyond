@extends('layouts.default')
@section('content')
                <div class="back-image"></div>
                <h1><small>Generate Ticket</small></h1>
                <?php echo Form::open(['route' => 'ticket.store', 'class' => 'ajax-form']) ?>
                <div class="alert alert-danger js-error" style="display: none; text-align: left;font-size: 13px;"></div>

                <br>
                <div class="form-group">
                    <input class="form-control" maxlength="100" name="name" placeholder="Name *" type="text">

                </div>

                <div class="form-group">
                    <input class="form-control" id="" name="email" placeholder="Email *" type="text">

                </div>


                <div class="form-group">
                    <textarea class="form-control" cols="40" id="" name="message" placeholder="Message *" rows="10"></textarea>

                </div>

                <button type="submit" class="btn btn-success js-submit">Submit</button>
                <?php echo Form::close() ?>

@stop
