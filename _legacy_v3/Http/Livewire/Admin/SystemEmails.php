<?php

namespace Modules\SaasPanel\Http\Livewire\Admin;

use Livewire\Component;
use Modules\SaasPanel\Models\Website;
use Modules\SaasPanel\Models\WebsiteServer;
use Modules\SaasPanel\Notifications\UserDemoExpiredNotification;

class SystemEmails extends Component
{
    public $listeners = [
    ];

    public function render()
    {

        $notificationClasses = [];
        $notificationsPath = dirname(dirname(dirname(__DIR__))) . '/Notifications';
        $scanDir = scandir($notificationsPath);
        if ($scanDir) {
            foreach ($scanDir as $file) {
                if ($file == '.' || $file == '..') {
                    continue;
                }
                if (!str_contains($file, 'Notification')) {
                    continue;
                }
                $file = str_replace('.php', '', $file);

                $notificationClasses[] = [
                    'class' => $file,
                    'path' => $notificationsPath . '/' . $file . '.php',
                    'name' => $file
                ];
            }
        }

        return view('panel::admin.livewire.system-emails', [
            'notificationClasses' => $notificationClasses
        ]);
    }

}
