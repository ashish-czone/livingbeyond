@extends('frontend::layouts.default')
@section('content')

    <div>
        <p><a href="<?php echo route('login');?>">LOGIN</a></p>
        <p><a href="<?php echo route('registration');?>" style="font-weight: bold">SIGN UP</a></p>
    </div>
@stop
