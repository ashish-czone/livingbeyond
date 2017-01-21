@extends('frontend::layouts.default')
@section('content')
    <?php echo Form::open(['route' => 'order.store']) ?>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Select</th>
            <th>Subscription</th>
            <th>Duration Type</th>
            <th>Type</th>
            <th>Price</th>
        </tr>
        </thead>
        <tbody>

        <?php
        foreach ($subscriptionTypes as $subscriptionType){
        ?>

        <tr>
            <td><input name="subscription_type_id" type="radio" value="{{ $subscriptionType->subscription_type_id }}"> </td>
            <td>{{ $subscriptionType->title }}</td>
            <td>{{ $durationTypes[$subscriptionType->duration_type] }}</td>
            <td>{{ $subscriptionType->duration }}</td>
            <td>Rs. {{ $subscriptionType->amount }}</td>

        </tr>
        <?php }?>

        <tr><td colspan="5"><button type="submit" class="btn btn-primary btn-block btn-flat js-submit">Submit</button></td></tr>

        </tbody>
    </table>
    <?php echo Form::close() ?>
@stop