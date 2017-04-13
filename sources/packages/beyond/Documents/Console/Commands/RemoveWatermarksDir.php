<?php

namespace Beyond\Documents\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class RemoveWatermarksDir extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'removeWatermarksDir';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Removes yesterday watermarks directory from storage';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $dir = date('d_m_Y',strtotime("-2 days"));
        if(file_exists(storage_path('app'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$dir)))
        {
            Storage::deleteDirectory('public'.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$dir);
        }

        File::append('/home/livingb3/public_html/cron.txt', date("H:i:s").' expiration dir\n');
        //$this->line();
    }
}
