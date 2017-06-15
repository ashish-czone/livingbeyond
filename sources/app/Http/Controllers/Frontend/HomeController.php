<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\FrontendController;
use Czone\Core\Theme\Requests\ContactUsRequest;
use Illuminate\Support\Facades\Mail;
use Swift_SmtpTransport;
use Swift_Mailer;


class HomeController extends FrontendController
{
    public function index(){

        return view('theme.home');
    }

    public function home()
    {
        return redirect()->route('home');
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

    public function showTnc(){

        return view('theme.tnc');
    }

    public function showPP(){

        return view('theme.privacy_policy');
    }

    public function sendContact(ContactUsRequest $contactUsRequest)
    {
        $data   =   $contactUsRequest->all();
        Mail::send('theme.contact_us_mail',$data,function($message){
            $message->to(config("theme.communication.mail_from"), Null)
                    ->subject(isset($data['name'])?'COMMUNICATION RECEIVED FROM '.$data['name']:'COMMUNICATION RECEIVED FROM ')
                    //->from(config("theme.communication.address", 'info@livingbeyond.in'),config("theme.communication.name", 'Living Beyond'));
            ;
            // from is not getting set using above code, gmail sets from itself as per user of a/c.
        });

        return response()->json([   'success'  =>  1, 'message' =>  'Thank You For Your Mail'   ]);
    }

}