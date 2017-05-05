<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\FrontendController;
use Czone\Core\Theme\Requests\ContactUsRequest;
use Illuminate\Support\Facades\Mail;


class HomeController extends FrontendController
{
    public function index(){

        return view('theme.home');
    }

    public function showAboutUs(){

        return view('theme.about');
    }

    public function showFaq(){

        return view('theme.faq');
    }

    public function showContact(){

        return view('theme.contact');
    }

    public function sendContact(ContactUsRequest $contactUsRequest)
    {
        $data   =   $contactUsRequest->all();
        Mail::send('theme.contact_us_mail',$data,function($message){
            $message->to('saurabh.sri@czonetechnologies.com', Null)
                    ->subject('Living Info')
                    ->from('info@livingbeyond.in',config("mail.from.name", 'Livingbeyond'));
            // from is not getting set using above code, gmail sets from itself as per user of a/c.
        });

        return response()->json([   'success'  =>  1   ]);
    }

}