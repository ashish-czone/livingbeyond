<?php

namespace Beyond\Epilogues\Console\Commands;

use Beyond\Epilogues\Services\EpilogueService;
use Beyond\Users\Models\User;
use Illuminate\Console\Command;
use Beyond\Epilogues\Models\Epilogue;
use Illuminate\Support\Facades\Mail;

class SendEpilogues extends Command
{
    protected $_epilogueService;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sendEpilogues';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'sends epilogue to pre registered requests';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(EpilogueService $epilogueService)
    {
        parent::__construct();
        $this->_epilogueService =   $epilogueService;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        set_time_limit(0);

        $requests   =   Epilogue::whereNull('start_at')
                                ->get();
        if(!empty($requests)){
            foreach ($requests as $req)
            {
                /*$req->start_at  =   new \DateTime();
                $req->save();*/

                $user   =   User::findOrFail($req->user_id);
                $epilouge   =   $this->_epilogueService->generateEpilogueOfUser((int)$req->epilogue_id);
                Mail::send('beyond.epilogues.epilogue_mail', ['download_link'=>route('user.download_epilogue', $epilouge->code), 'user_name'=>$user->name, 'avail_till'=>date('d/m/Y', strtotime('+90 day'))], function ($message) use ($user) {
                    $message->to($user->email, NULL)
                        ->subject('THE EPILOGUE FOR '.$user->name);
                });

                $req->end_at  =   new \DateTime();
                $req->save();
            }
        }else{
            echo "No pending requests to process";
        }

    }
}
