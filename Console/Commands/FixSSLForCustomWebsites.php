<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use MicroweberPackages\Modules\Panel\Models\Website;

class FixSSLForCustomWebsites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:fix-ssl-for-custom-websites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix SSL for custom websites';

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
        $findWebsites = Website::where('domain_type', 'custom')->get();

        if ($findWebsites) {
            foreach ($findWebsites as $website) {
                $this->info('Fixing SSL for website: ' . $website->domain);
                $action = new \MicroweberPackages\Modules\Panel\Actions\FixSSLForWebsite();

                $secureStatus =  $action->runSslFix($website->id);
                if($secureStatus){
                    $this->info('SSL fixed for website: ' . $website->domain);
                } else {
                    $this->error('SSL not fixed for website: ' . $website->domain);
                }

            }
        }


        return 0;
    }
}
