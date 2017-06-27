<?php

namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\FrontendController;
use Beyond\Users\Models\User;
use Czone\Core\Theme\Requests\ContactUsRequest;
use Czone\Subscriptions\Services\SubscriptionService;
use Czone\Subscriptions\Services\SubscriptionTypeService;
use Illuminate\Support\Facades\Mail;
use Swift_SmtpTransport;
use Swift_Mailer;
use Czone\Sales\Orders\Models\Order;
use Illuminate\Support\Facades\App;


class HomeController extends FrontendController
{
    protected $_subscriptionService;
    protected $_subscriptionTypeService;
    public function __construct(SubscriptionTypeService $subscriptionTypeService, SubscriptionService $subscriptionService)
    {
        $this->_subscriptionTypeService =   $subscriptionTypeService;
        $this->_subscriptionService =   $subscriptionService;
    }

    public function invoice()
    {
        $subscription=$this->_subscriptionService->getSubscriptionById(90);
        $order = Order::findOrFail(150);
        $durationTypes  =   $this->_subscriptionTypeService->getDurationTypeOptions();
        $user   =   User::findOrFail(81);
        $params =   ['subscription' =>  $subscription, 'user'  =>  $user, 'order' => $order, 'duration_types'   =>  $durationTypes];

        $path = storage_path('app/public'.DIRECTORY_SEPARATOR);
        $file = $path . 'subscription_activated_' . $user->id . '.pdf';

        $pdf = App::make('dompdf.wrapper');
        @$pdf->loadView('sales.orders.invoice', ['subscription' =>  $subscription, 'user'  =>  $user, 'order' => $order, 'duration_types'   =>  $durationTypes])
            //->setPaper('a4', 'portrait')
            ->save($file);

        return response()->download($file);
    }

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
        Mail::send('theme.contact_us_mail',$data,function($message) use($data) {
            $message->to(config("theme.communication.mail_from"), Null)
                    ->subject(isset($data['name'])?'COMMUNICATION RECEIVED FROM '.$data['name']:'COMMUNICATION RECEIVED FROM LivingBeyond')
                    //->from(config("theme.communication.address", 'info@livingbeyond.in'),config("theme.communication.name", 'Living Beyond'));
            ;
            // from is not getting set using above code, gmail sets from itself as per user of a/c.
        });

        return response()->json([   'success'  =>  1, 'message' =>  'Thank You for writing to us!'   ]);
    }

}