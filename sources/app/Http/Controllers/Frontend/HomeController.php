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
        Mail::send('',[],function($message) use ($contactUsRequest){
            $message->to(config("mail.from.address", 'info@livingbeyond.in'), Null)
                ->subject('Living Info');
            $message->from(config("mail.from.address", 'info@livingbeyond.in'),config("mail.from.name", 'Livingbeyond'));
        });
    }

}