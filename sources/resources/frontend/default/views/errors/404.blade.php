@extends('theme.layouts.inner_layout')
@section('content')
    <section id="about" class="about-us">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <h1>About Us</h1>
                <div class="divider"></div>
               <!-- <p>Living Beyond Page</p>-->
            </div>
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="about-item scrollpoint sp-effect2">
                        <h2>{{ $exception->getMessage() }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@stop
