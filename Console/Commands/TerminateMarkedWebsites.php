<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use MicroweberPackages\Modules\Panel\Models\Website;

class TerminateMarkedWebsites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:terminate-marked-websites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Terminate marked websites';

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
     * @return int
     */
    public function handle()
    {
        $findSuspendedWebsites = Website::where('status', Website::STATUS_SUSPENDED)->get();
        if ($findSuspendedWebsites) {
            foreach ($findSuspendedWebsites as $website){

                $daysCreated = Carbon::parse($website->created_at)->diffInDays(Carbon::now());
                if ($daysCreated < 30) {
                    continue;
                }

                $this->info('Created before days: ' . $daysCreated);

                Auth::loginUsingId($website->user_id);

                $this->info('Terminating website: ' . $website->domain);

                $website->terminate();

            }
        }

        return 0;
    }
}
