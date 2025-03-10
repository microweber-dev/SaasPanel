<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use MicroweberPackages\Modules\Panel\Models\Website;

class ClearAllWebsitesCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:clear-all-websites-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all websites cache';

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
        $findWebsites = Website::get();
        if ($findWebsites) {
            $this->output->progressStart(count($findWebsites));

            foreach ($findWebsites as $findWebsiteItem) {
                if (!$findWebsiteItem) {
                    continue;
                }
                Auth::loginUsingId($findWebsiteItem->user_id);
                $selectedId = $findWebsiteItem->id;
                $findWebsite = Website::where('id', $selectedId)->with('server')->first();
                if ($findWebsite) {

                    $this->info(' Clearing cache for website: ' . $findWebsite->domain);
                    $findWebsite->clearDomainCache();
                    $this->output->progressAdvance();
                    sleep(5);
                }

            }
            $this->output->progressFinish();


        }
        return 0;
    }
}
