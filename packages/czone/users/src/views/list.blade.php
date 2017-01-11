@extends('frontend::layouts.default')
@section('content')
<!--<div>
    <p style="margin-top: -30px;margin-left: 308px;"><a href="<?php /*echo route('customer.create');*/?>" class="btn-success">Add New</a></p>
    <h1><small>Add New Customer</small></h1>
</div>
--><table class="table table-bordered">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
      <!--  <th>Edit</th>-->
    </tr>
    </thead>
    <tbody>
<?php $cnt = 1;
foreach ($users as $data){
    ?>

    <tr>
        <th scope="row">{{$cnt++}}</th>
        <td>{{ucwords($data->name)}}</td>
        <td>{{$data->email}}</td>
      <!--  <td>Edit</td>-->

    </tr>
<?php }?>
    </tbody>
</table>
@stop
