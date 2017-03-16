@extends('theme.layouts.inner_layout')
@section('content')
    <section id="about" class="about-us">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <h1>Contact Us</h1>
                <div class="divider"></div>
                <p>Living Beyond Page</p>
            </div>
            <div class="row contact">
                <!--<div class="col-sm-4">
                    <h3>HS Tech Support </h3>
                    <hr>
                    <address>
                        <strong>USA address:</strong> eNest LLC 4809, E Thistle Landing, Dr. Suit 100 AZ 85044 USA ,<br>
                        <strong>Phone:</strong> +1-888-414-6658
                    </address>

                    <address>
                        <strong>Germany Address:</strong>  (Haftungsbeschraenkt/Limited-Liability), Morsering 2, Munich 80937 Germany , <br>
                        <strong>Phone:</strong> +49 151 2757 2810
                    </address>
                </div>-->

                <div class="col-sm-8 contact-form">
                    <form id="contact" method="post" class="form-horizontal" role="form">

                            <div class="col-xs-12 col-md-12 form-group">
                                <input class="form-control" id="name" name="name" placeholder="Name" type="text" required autofocus />
                            </div>
                            <div class="col-xs-12 col-md-12 form-group">
                                <input class="form-control" id="email" name="email" placeholder="Email" type="email" required />
                            </div>
                            <div class="col-xs-12 col-md-12 form-group">
                                <textarea class="form-control" id="message" name="message" placeholder="Message" rows="5"></textarea>
                            </div>

                        <br />
                            <div class="col-xs-12 col-md-12 form-group">
                                <button class="btn btn-default pull-right" type="submit">Submit</button>

                    </form>
                </div>
            </div>
        </div>

    </section>








</div>
@stop
