<?php
namespace MicroweberPackages\Modules\Panel\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use MicroweberPackages\Modules\Panel\Models\SystemEmail;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServer;
use MicroweberPackages\Modules\Panel\Models\WebsiteTemplate;
use MicroweberPackages\Notification\Models\MailTemplate;
use MicroweberPackages\Notification\Models\NotificationMailLog;
use MicroweberPackages\Order\Models\Order;
use MicroweberPackages\User\Models\User;
use PhpOffice\PhpSpreadsheet\Calculation\Web;

class AdminController extends \MicroweberPackages\Admin\Http\Controllers\AdminController {

    public function index(Request $request)
    {

        $paymentsToday = 0;
        $getPaymentsToday = Order::whereDate('created_at', date('Y-m-d'))
            ->where('is_paid', 1)->get();
        if ($getPaymentsToday) {
            foreach ($getPaymentsToday as $payment) {
                $paymentsToday += $payment->amount;
            }
        }
        $paymentsToday = currency_format($paymentsToday, 'USD');
        $cardStats = [];
        $findPreparedAccountsUser = User::where('username', '__prepared_accounts_owner__')->first();
if($findPreparedAccountsUser) {
    $cardStats = [
        [
            'name' => 'Registered Today',
            'value' => User::whereDate('created_at', date('Y-m-d'))
                ->where('id', '!=', $findPreparedAccountsUser->id)
                ->count(),
            'icon' => 'mdi mdi-account-multiple',
            'bgClass' => 'bg-success',
            'textClass' => 'text-white',
            'link' => route('admin.panel.index') . '?filters[createdAt]=' . date('Y-m-d')
        ],
        [
            'name' => 'Sites Today',
            'value' => Website::whereDate('created_at', date('Y-m-d'))
                ->where('user_id', '!=', $findPreparedAccountsUser->id)
                ->count(),
            'icon' => 'mdi mdi-web',
            'bgClass' => 'bg-info',
            'textClass' => 'text-white',
            'link' => route('admin.panel.index') . '?filters[createdAt]=' . date('Y-m-d')
        ],
        [
            'name' => 'Published Sites',
            'value' => Website::where('is_published', 1)
                ->where('user_id', '!=', $findPreparedAccountsUser->id)
                ->count(),
            'icon' => 'mdi mdi-check-circle-outline',
            'bgClass' => 'bg-success',
            'textClass' => 'text-white',
            'link' => route('admin.panel.index') . '?filters[isPublished]=1'
        ],
//            [
//                'name' => 'Published Sites Today',
//                'value' => Website::where('is_published', 1)->whereDate('created_at', date('Y-m-d'))->count(),
//                'icon' => 'mdi mdi-check-circle-outline',
//                'bgClass' => 'bg-success',
//                'textClass' => 'text-white',
//                'link' => route('admin.panel.index') . '?is_published=1&created_at=' . date('Y-m-d')
//            ],
        [
            'name' => 'Users',
            'value' => User::where('id', '!=', $findPreparedAccountsUser->id)
                ->count(),
            'icon' => 'mdi mdi-account-multiple',
            'bgClass' => 'bg-primary',
            'textClass' => 'text-white',
            // 'link' => route('admin.panel.index')
        ],
        [
            'name' => 'Sites',
            'value' => Website::where('user_id', '!=', $findPreparedAccountsUser->id)
                ->count(),
            'icon' => 'mdi mdi-web',
            'bgClass' => 'bg-info',
            'textClass' => 'text-white',
            // 'link' => route('admin.panel.index')
        ],
        [
            'name' => 'Payments Today',
            'value' => $paymentsToday,
            'icon' => 'mdi mdi-cash',
            'bgClass' => 'bg-success',
            'textClass' => 'text-white',
            'link' => route('admin.panel.index') . '?filters[paymentsAt]=' . date('Y-m-d')
        ]
    ];
}
        return view('panel::admin.index', [
            'cardStats' => $cardStats
        ]);
    }

    public function templates(Request $request)
    {
        $templates = WebsiteTemplate::orderBy('position', 'asc')->get();

        $cardStats = [
            [
                'name' => 'Templates',
                'value' => $templates->count(),
                'icon' => 'mdi mdi-view-grid-plus-outline',
                'bgClass' => 'bg-primary',
                'textClass' => 'text-white'
            ]
        ];

        return view('panel::admin.templates', compact('templates', 'cardStats'));
    }

    public function settings(Request $request)
    {
        return view('panel::admin.settings');
    }

    public function servers(Request $request)
    {
        $cardStats = [
            [
                'name' => 'Servers',
                'value' => WebsiteServer::count(),
                'icon' => 'mdi mdi-server-network',
                'bgClass' => 'bg-primary',
                'textClass' => 'text-white'
            ]
        ];

        return view('panel::admin.servers', [
            'cardStats' => $cardStats
        ]);
    }

    public function userPreview(Request $request, $id)
    {
        $user = \MicroweberPackages\User\Models\User::find($id);

        if (!$user) {
            return redirect()->back();
        }

        return view('panel::admin.user-preview', compact('user'));
    }

    public function userEmailPreview(Request $request, $id)
    {

        if (!$id) {
            return redirect()->back();
        }

        $findEmailLog = NotificationMailLog::where('id', $id)->first();
        if (!$findEmailLog) {
            return redirect()->back();
        }

        return $findEmailLog->html;

    }

    public function systemEmails()
    {

        return view('panel::admin.system-emails', [
            'systemEmails' => ''
        ]);
    }

    public function systemEmailPreview($className)
    {
        $find = MailTemplate::where('type', $className)->first();
        if (!$find) {
            return redirect()->back();
        }

        $user = User::first();

        $instanceOfNotification = app('MicroweberPackages\Modules\Panel\Notifications\\' . $find->type);
        $instanceOfNotification->notificationData = [
            'first_name' => 'Jhon',
            'last_name' => 'Doe',
            'website_name' => 'My Website',
            'website_edit_link' => 'http://mywebsite.com/edit',
            'security_transfer_code' => '123456'
        ];

        echo $instanceOfNotification->toMail($user)->render();
    }
}
