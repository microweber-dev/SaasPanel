<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Carbon\Carbon;
use Composer\Config;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpiredNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpireLastReminderNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoExpireReminderNotification;
use MicroweberPackages\Modules\Panel\Notifications\UserDemoHowIsGoingNotification;
use MicroweberPackages\Modules\Panel\UserDemo;
use MicroweberPackages\Notification\Models\NotificationMailLog;
use MicroweberPackages\User\Models\User;
use MicroweberPackages\Utils\Mail\MailSender;

class ProcessMails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:process-mails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process mails';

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
        $this->info('Processing mails');

        $users = User::where('demo_started_at', '>', 0)
            ->where('demo_expired', 0)
            ->limit(100)
            ->get();

        foreach ($users as $user) {

            $activeSubscription = getUserActiveSubscriptionPlanBySKU($user->id, 'hosting');
            if ($activeSubscription) {
                continue;
            }

            $daysLeft = Carbon::parse($user->demo_started_at)->diffInDays(Carbon::now());
            if ($daysLeft >= 14) {

                UserDemo::deactivate($user->id);

            } else if ($daysLeft == 7) {

                $checkMailLog = NotificationMailLog::where('type', 'UserDemoExpireReminder')
                    ->where('notifiable_type', 'user')
                    ->where('notifiable_id', $user->id)
                    ->first();
                if ($checkMailLog == null) {

                    // Send reminder notification email
                    $mailLog = new NotificationMailLog();
                    $mailLog->type = 'UserDemoExpireReminder';
                    $mailLog->notifiable_type = 'user';
                    $mailLog->notifiable_id = $user->id;
                    $mailLog->save();

                    $this->info('Sending UserDemoExpireReminderNotification to user: ' . $user->email);
                    Notification::sendNow($user, new UserDemoExpireReminderNotification());

                }
            } else if ($daysLeft == 4) {

                $checkMailLog = NotificationMailLog::where('type', 'UserDemoHowIsGoing')
                    ->where('notifiable_type', 'user')
                    ->where('notifiable_id', $user->id)
                    ->first();
                if ($checkMailLog == null) {

                    // Send reminder notification email
                    $mailLog = new NotificationMailLog();
                    $mailLog->type = 'UserDemoHowIsGoing';
                    $mailLog->notifiable_type = 'user';
                    $mailLog->notifiable_id = $user->id;
                    $mailLog->save();

                    $this->info('Sending UserDemoHowIsGoingNotification to user: ' . $user->email);
                    Notification::sendNow($user, new UserDemoHowIsGoingNotification([
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'upgrade_link'=> site_url('projects/plans')
                    ]));

                }

            } else if ($daysLeft == 12) {

                $checkMailLog = NotificationMailLog::where('type', 'UserDemoExpireLastReminder')
                    ->where('notifiable_type', 'user')
                    ->where('notifiable_id', $user->id)
                    ->first();
                if ($checkMailLog == null) {

                    // Send reminder notification email
                    $mailLog = new NotificationMailLog();
                    $mailLog->type = 'UserDemoExpireLastReminder';
                    $mailLog->notifiable_type = 'user';
                    $mailLog->notifiable_id = $user->id;
                    $mailLog->save();

                    $this->info('Sending UserDemoExpireLastReminderNotification to user: ' . $user->email);
                    Notification::sendNow($user, new UserDemoExpireLastReminderNotification([
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'upgrade_link'=> site_url('projects/plans')
                    ]));

                }
            }
        }

        return 0;
    }
}
