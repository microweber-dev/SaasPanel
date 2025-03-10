<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Carbon\Carbon;
use Carbon\CarbonInterval;
use Composer\Config;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpiredNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpireLastReminderNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpireReminderNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoHowIsGoingNotification;
use MicroweberPackages\Modules\Panel\UserDemo;
use MicroweberPackages\Notification\Models\NotificationMailLog;
use MicroweberPackages\User\Models\User;
use MicroweberPackages\Utils\Mail\MailSender;

class SuspendExpiredDemoWebsites extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:suspend-expired-demo-websites';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Suspend expired demo websites for deletion';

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
        $startTime = microtime(true);

//        $findServer = WebsiteServer::where('name', 'Plesk.Microweber.page')->first();
//        if (!$findServer) {
//            $this->info('Server not found');
//            return 0;
//        }

        $defaultWebsiteServerId = get_option('default_website_server_id', 'panel');
        $findServer = WebsiteServer::where('id', $defaultWebsiteServerId)->first();
        if ($findServer == null) {
            return [
                'error' => 'No default website server found, please set one in the panel settings'
            ];
        }


        $findWebsites = Website::where('website_server_id',$findServer->id)
            ->where(function ($query) {
                $query->where('status', null);
                $query->orWhereNot('status', Website::STATUS_SUSPENDED);
            })
//            ->limit(200)
            ->get();


        if ($findWebsites->count() == 0) {
            $this->info('Websites not found');
            return 0;
        }

        foreach ($findWebsites as $website) {

            if ($website->status == Website::STATUS_SUSPENDED) {
                continue;
            }
            if (!$website->user) {
                continue;
            }

            if ($website->user->email == '__prepared_accounts_owner__@microweber.bg') {
                continue;
            }

            $activeSubscription = getUserActiveSubscriptionPlanBySKU($website->user->id, 'hosting');
            if ($activeSubscription) {
                continue;
            }

            $daysCreated = Carbon::parse($website->created_at)->diffInDays(Carbon::now());
            if ($daysCreated < 16) {
                continue;
            }

            $daysLeft = Carbon::parse($website->user->demo_started_at)->diffInDays(Carbon::now());
            if ($daysLeft < 16) {
                continue;
            }

            $this->info('-----------------------------------');
            $this->info('User: ' . $website->user->email);
            $this->info('Website: ' . $website->id . ' ' . $website->name . ' ' . $website->created_at);
            $this->info('Website domain: ' . $website->domain);
            $this->info('Created before days: ' . $daysCreated);
            $this->info('Days left: ' . $daysLeft);
            $this->info('-----------------------------------');

            Auth::loginUsingId($website->user_id);
            $this->info('Suspend website: ' . $website->domain);
            $suspended = $website->suspend();
            if ($suspended) {
                $this->info('Website suspended');
            } else {
                $this->info('Error suspending website');
            }

        }

        $endTime = microtime(true);

        $this->info('Time: ' . CarbonInterval::seconds(round($endTime - $startTime))
                ->cascade()
                ->forHumans());

        return 0;
    }
}
