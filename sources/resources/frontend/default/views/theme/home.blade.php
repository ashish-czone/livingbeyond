@extends('theme.layouts.default')
@section('content')


<section id="why-finclosure">
    <div class="container">

        <div class="section-heading scrollpoint sp-effect3">
            <h1>Why this FINCLOSURE?</h1>
            <div class="divider"></div>
            <!--<p>Living Beyond Page</p>-->
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="col-md-6 no-padding-finclosure">
                <p>
                    Because LIFE IS UNCERTAIN.</p>
                    <p>
                    And our busy and stressful lifestyles leave very little time in our

                    hands to be organized in a profound manner about ‘Money’ – our own hard earned money!!
</p>
                    <p>
                    We work hard throughout our lives, putting in extra efforts, at times sacrificing our family time,

                    making adjustments to our wishes and dreams, to ensure a financially secured future for our

                    family – with or without us being there for them.
                </p>
                </div>
                <div class="col-md-6 no-padding-finclosure-right">
                <p>

                    Because at times, we wish to be secretive about our finances, so that we may accumulate some ‘hidden

                    assets’ to be used only in times of most critical emergencies, or sometimes we are simply being

                    too protective! So, what if our surviving family do not get to know about such savings at all!!!
                </p>
                <p>

                    All our efforts and hard work may get wasted because unknowingly and often unwillingly, we

                    find it hard to stay updated &amp; organized about our finances, often delaying it - day after day.

                    And LIFE IS UNCERTAIN!!
                </p>
                </div>
                <p>

                    And ‘THE FINCLOSURE’ is a step towards being better prepared for such uncertainty. The

                    survivors shall hear from you! They shall receive compilation of information stored by you in

                    ‘the FINCLOSURE’, the compilation being aptly named by us as ‘The Epilogue’ – the concluding

                    remark to the journey of life!!!
                </p>
                <span class="click-here"><a href="<?php echo route('registration');?>" > <strong class="register">Register NOW....</strong> </a> & Be Prepared!!!</span>

            </div>
        </div>
    </div>
</section>


    <section id="about">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <h1>How it works ?</h1>
                <div class="divider"></div>
                <!--<p>Living Beyond Page</p>-->
            </div>

            <div class="row">
                <div class="col-md-12">

                        <div class="col-md-2-work">
                            <div class="about-item scrollpoint sp-effect2">
                                <i class="fa fa-eye fa-2x"></i>
                                <h3> Easy to join</h3>
                                <p>Complete simple subscription process; start organizing financial records in a systematic & comprehensive way, maintaining complete confidentiality</p>
                            </div>
                        </div>
                        <div class="col-md-2-work" >
                            <div class="about-item scrollpoint sp-effect5">
                                <i class="fa fa-plus fa-2x"></i>
                                <h3>Add Confidants</h3>
                                <p>Your Trusted Allies – persons with whom one shares a secret or private matter, entrusted with the responsibility of sorting out finances after user’s demise</p>
                            </div>
                        </div>
                        <div class="col-md-2-work" >
                            <div class="about-item scrollpoint sp-effect5">
                                <i class="fa fa-refresh fa-2x"></i>
                                <h3>the ‘FINCLOSURE’</h3>
                                <p>Update Holding Accounts Section, Service Provider Personnel Section & My Finance Section, & add documentary records for various financial instruments</p>
                            </div>
                        </div>
                        <div class="col-md-2-work" >
                            <div class="about-item scrollpoint sp-effect1">
                                <i class="fa fa-clock-o fa-2x"></i>
                                <h3>Regular Logins</h3>
                                <p>Follow defined login schedule - mark your presence by regular logins & prevent disclosure of financial information to confidants during your Lifetime</p>
                            </div>
                        </div>
                        <div class="col-md-2-work" >
                            <div class="about-item scrollpoint sp-effect1">
                                <i class="fa fa-envelope fa-2x"></i>
                                <h3>The Epilogue Mail</h3>
                                <p>Missed Login Schedule – Get Reminders; And if no login happens still, system triggers ‘Epilogue’ delivery to Confidants over mail, thereby completing the process</p>
                            </div>
                        </div>

                </div>
            </div>
        </div>
    </section>

    <section id="features">
        <div class="container">
            <div class="section-heading scrollpoint sp-effect3">
                <h1>Features</h1>
                <div class="divider"></div>
               <!-- <p>Learn more about this feature packed App</p>-->
            </div>
            <div class="row">
                <div class="col-md-4 col-sm-4 scrollpoint sp-effect1">
                    <div class="media text-right feature">
                        <a href="{{route('faq')}}#the_epilogue" class="pull-right">
                            <i class="fa fa-cogs fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">The Epilogue</h3>
                            Your financial record is shared with the Confidants in the form of a duly

                            compiled pdf file
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a href="{{ route('faq') }}#doxe" class="pull-right">
                            <i class="fa fa-file-text fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Dox – E</h3>
                            A slang used in commercial parlance for the person carrying documents from

                            one place to another, ‘Doxy’, reframed as ‘Dox-E’ - Living Beyond is also your digital

                            document storage to store documents in pdf & jpeg formats in a sorted manner and

                            carry them with you on the go!
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a href="{{route('faq')}}" class="pull-right">
                            <i class="fa fa-comment fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Notes</h3>
                            Option to add explanatory/informatory notes to all Financial Records, an easy way to leave instructions or directions for users of this information, making things easier for them.
                        </div>
                    </div>
                    <div class="media text-right feature">
                        <a href="{{route('faq')}}#share" class="pull-right">
                            <i class="fa fa-share-alt fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Document Sharing</h3>
                            Download or directly share the documents stored in Dox-E over email for them.
                        </div>
                    </div>

                </div>
                <div class="col-md-4 col-sm-4" >
                    <img src="<?php echo asset('frontend/images/freeze/iphone-freeze.png') ?>" class="img-responsive scrollpoint sp-effect5" alt="">
                    <span class="click-here">Click to <a href="<?php echo route('registration');?>" > <strong class="register">register</strong> </a> & explore!</span>
                </div>
                <div class="col-md-4 col-sm-4 scrollpoint sp-effect2">
                    <div class="media feature">
                        <a href="{{ route('faq') }}#epilogue_letter" class="pull-left">
                            <i class="fa fa-envelope fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading left">The Epilogue Letter</h3>
                            Leave message for your loved ones-speak your heart out!! this

                            letter can be stored in Dox-E & forms part of the Epilogue
                        </div>
                    </div>
                    <div class="media feature">
                        <a href="{{ route('faq') }}#watermarking" class="pull-left">
                            <i class="fa fa-pencil fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading left">Watermarking</h3>
                            Create watermarked copies of the documents stored in Dox-E before submitting them to any organization or person for any purpose, and download or share them over mail. A perfect way to reduce the potential misuse of your critical documents when submitted to others.
                        </div>
                    </div>
                    <div class="media feature">
                        <a href="{{ route('faq') }}#login_schedule" class="pull-left">
                            <i class="fa fa-calendar fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading left">Login Schedule</h3>
                            Define your login schedule as per your convenience with options to

                            choose from 7 days, 15 days, monthly and quarterly login revisit intervals.
                        </div>
                    </div>
                    <!--<div class="media feature">
                        <a class="pull-left" href="#">
                            <i class="fa fa-comment fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading">Notes</h3>
                            option to add explanatory/informatory notes to all Financial Records, an easy

                            way to leave instructions or directions for users of this information, making things easier

                            for them.
                        </div>
                    </div>-->
                    <div class="media feature">
                        <a href="{{route('faq')}}#much_more" class="pull-left">
                            <i class="fa fa-plus fa-2x"></i>
                        </a>
                        <div class="media-body">
                            <h3 class="media-heading left">And much more!</h3>
                            Mobile optimized, Fast loading design, User friendly interface, SSL layer with 256 bit encryption
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section id="screens">
        <div class="container">

            <div class="section-heading scrollpoint sp-effect3">
                <!--<h1>Demo</h1>-->
                <img src="<?php echo asset('frontend/images/google-play-badge.png') ?>" width="200px"  />
                <div class="divider"></div>
                <!--<p>See what’s included in the App</p>-->
            </div>

           <!-- <div class="filter scrollpoint sp-effect3">
                <a href="javascript:void(0)" class="button js-filter-all active">All Screens</a>
                <a href="javascript:void(0)" class="button js-filter-one">User Access</a>
                <a href="javascript:void(0)" class="button js-filter-two">Social Network</a>
                <a href="javascript:void(0)" class="button js-filter-three">Media Players</a>
            </div>-->
            <div class="slider filtering scrollpoint sp-effect5" >

                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/user_detail.jpg') ?>" alt="">
                    <!--<h4>Sign Up</h4>-->
                </div>
                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/holding_account.jpg') ?>" alt="">
                    <!--<h4>Event Calendar</h4>-->
                </div>
                <div class="two">
                    <img src="<?php echo asset('frontend/images/freeze/screens/Service_provider_personal.jpg') ?>" alt="">

                   <!-- <h4>Some Options</h4>-->
                </div>
                <div class="three">
                    <img src="<?php echo asset('frontend/images/freeze/screens/dox-e.jpg') ?>" alt="">
                  <!--  <h4>Sales Analysis</h4>-->
                </div>

                <div class="one">
                    <img src="<?php echo asset('frontend/images/freeze/screens/notification.jpg') ?>" alt="">
                   <!-- <h4>Sign Up</h4>-->
                </div>

            </div>
        </div>
    </section>

<section id="reviews">
    <div class="container">
        <div class="section-heading inverse scrollpoint sp-effect3">
            <h1>Reviews</h1>
            <div class="divider"></div>
            <p>Read What People Are Saying About Us</p>
        </div>
        <div class="row">
            <div class="col-md-10 col-md-push-1 scrollpoint sp-effect3">
                <div class="review-filtering">
                    <div class="review">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="review-person">
                                    <img src="<?php echo asset('frontend/images/freeze/93.jpg') ?>" class="img-responsive">
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="review-comment">
                                    <h3>"As a working woman, I do want to have some of my own savings under my own control. This app provides me with a fulfilling sense of financial independence and also the surety of making my savings available for my family when required - a perfect balancing act!!!”</h3>
                                    <p>
                                        Shruti Gupta, Logistics Professional
                                                <!--<span>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star-o fa-lg"></i>
                                                </span>-->
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="review rollitin">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="review-person">
                                    <img src="<?php echo asset('frontend/images/freeze/93.jpg') ?>" alt="" class="img-responsive">

                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="review-comment">
                                    <h3>"I am delighted to use this product. Being a retired person without a regular source of income, i do not wish to disclose all my retirement funds to my children at present. But I still can leave my money for them safely. Relieving !!”</h3>
                                    <p>
                                        V. B. Pathak , Retired Professor
                                               <!-- <span>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star-half-o fa-lg"></i>
                                                    <i class="fa fa-star-o fa-lg"></i>
                                                </span>-->
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="review rollitin">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="review-person">
                                    <img src="<?php echo asset('frontend/images/freeze/93.jpg') ?>" alt="" class="img-responsive">
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="review-comment">
                                    <h3>"Submitting copies of critical personal documents to someone has inherent risk of potential misuse for unintended purposes. Watermarking is a reasonable safeguard against such risk”</h3>
                                    <p>
                                        Rajesh Aggarwal, Banking Professional
                                                <!--<span>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star fa-lg"></i>
                                                    <i class="fa fa-star-half-o fa-lg"></i>
                                                    <i class="fa fa-star-o fa-lg"></i>
                                                </span>-->
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="review rollitin">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="review-person">
                                    <img src="<?php echo asset('frontend/images/freeze/93.jpg') ?>" alt="" class="img-responsive">
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="review-comment">
                                    <h3>"I feel much more organized and relaxed about my investment records now”</h3>
                                    <p>
                                        Shobhit Jain, Businessman
                                        <!--<span>
                                            <i class="fa fa-star fa-lg"></i>
                                            <i class="fa fa-star fa-lg"></i>
                                            <i class="fa fa-star fa-lg"></i>
                                            <i class="fa fa-star-half-o fa-lg"></i>
                                            <i class="fa fa-star-o fa-lg"></i>
                                        </span>-->
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="review rollitin">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="review-person">
                                    <img src="<?php echo asset('frontend/images/freeze/93.jpg') ?>" alt="" class="img-responsive">
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="review-comment">
                                    <h3>“Being a doctor, i always struggled for lack of time and organizing my finances and documents, relying more on agents and relationship managers… Now I have it well organized for me in my mobile app. And am relaxed that my family’s interests are well safeguarded."</h3>
                                    <p>
                                        Dr. Akshay Bhaskar, Senior Cardiologist
                                        <!--<span>
                                            <i class="fa fa-star fa-lg"></i>
                                            <i class="fa fa-star fa-lg"></i>
                                            <i class="fa fa-star fa-lg"></i>
                                            <i class="fa fa-star-half-o fa-lg"></i>
                                            <i class="fa fa-star-o fa-lg"></i>
                                        </span>-->
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>


</div>
@stop
