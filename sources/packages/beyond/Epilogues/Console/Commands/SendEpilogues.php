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
        $requests   =   Epilogue::where('status', '=', 0)
                                ->get();
        foreach ($requests as $req)
        {
            $user   =   User::findOrFail($req->user_id);
            $epilouge   =   $this->_epilogueService->generateEpilogueOfUser($req->user_id);

            dd(route('user.download_epilogue', $epilouge->code));

                    Mail::send('beyond.epilogues.epilogue_mail', ['actionText' => 'Your Epilogue', 'actionUrl'=>route('user.download_epilogue', $epilouge->code), 'level'=>'default'], function ($message) use ($user) {
                   $message->to($user->email, Null)
                       ->subject('LIVING BEYOND – EPILOGUE');
               });
        }
    }
}
