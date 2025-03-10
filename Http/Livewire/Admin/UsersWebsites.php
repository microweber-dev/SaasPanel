<?php

namespace MicroweberPackages\Modules\Panel\Http\Livewire\Admin;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Password;
use Livewire\Component;
use Livewire\WithPagination;
use MicroweberPackages\Export\Formats\XlsxExport;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteUser;
use MicroweberPackages\Order\Models\Order;
use MicroweberPackages\User\Models\User;

class UsersWebsites extends Component
{
    use WithPagination;

    public $listeners = [
        'userSubscriptionUpdated' => '$refresh',
        'setFiltersToUsersWebsites'=>'setFilters'
    ];

    protected $queryString = [
        'page',
        'filters'
    ];
    public $filters = [];

    public function setFilters($filtersEvent)
    {
        if (isset($filtersEvent['page'])) {
            $this->gotoPage($filtersEvent['page']);
        }
        if (isset($filtersEvent['filters'])) {
            $this->filters = $filtersEvent['filters'];
        }
    }

    public function loginAsAdminExecute($websiteId)
    {
        $user = auth()->user();
        if ($user->is_admin == false) {
            return;
        }

        $findWebsite = Website::where('id', $websiteId)->first();
        if ($findWebsite) {
            $loginWithTokenUrl = $findWebsite->getLoginWithTokenUrl();
            if (empty($loginWithTokenUrl)) {
                session()->flash('error', 'Can\'t get login token.');
                return redirect(route('admin.panel.websites'));
            }

            $this->dispatchBrowserEvent('redirectOnNewTab', $loginWithTokenUrl);
        }
    }

    public function exportWebsites()
    {
        $websiteUsers = $this->websiteUserQuery(true);

        $userIds = [];

        if ($websiteUsers->count() > 0) {
            foreach ($websiteUsers as $websiteUser) {
                $userIds[] = $websiteUser->id;
            }
        }

        $websitesMapped = [];
        $getAllWebsites = Website::whereIn('user_id', $userIds)->get();
        if ($getAllWebsites->count() > 0) {
            foreach ($getAllWebsites as $website) {
                $websitesMapped[$website->user_id][] = $website;
            }
        }

        $exportData = [];
        foreach ($websiteUsers as $websiteUser) {

            if (isset($websitesMapped[$websiteUser->id])) {
                $findWebsites = $websitesMapped[$websiteUser->id];
                foreach ($findWebsites as $website) {
                    $exportData[] = [
                        'website_user_id' => $website->user_id,
                        'website_user_email' => $websiteUser->email,
                        'website_id' => $website->id,
                        'website_created_at' => $website->created_at->format('Y-m-d H:i:s'),
                        'website_name' => $website->name,
                        'website_domain' => $website->domain,
                        'website_is_published' => $website->is_published,
                        'website_is_hidden' => $website->is_hidden,
                        'website_is_template_installed' => $website->is_template_installed,
                        'website_user_is_active' => $websiteUser->is_active,
                        'website_user_is_verified' => $websiteUser->is_verified
                    ];
                }
            } else {
                $exportData[] = [
                    'website_user_id' => $websiteUser->id,
                    'website_user_email' => $websiteUser->email,
                    'website_id' => '',
                    'website_created_at' => '',
                    'website_name' => 'User has no websites.',
                    'website_domain' => '',
                    'website_is_published' => '',
                    'website_is_hidden' => '',
                    'website_is_template_installed' => '',
                    'website_user_is_active' => $websiteUser->is_active,
                    'website_user_is_verified' => $websiteUser->is_verified
                ];
            }
        }

        $exportExcel = new XlsxExport();
        $exportExcel->data['mw_export_websites_' . date('Y-m-d-H-i-s')] = $exportData;
        $exportExcel = $exportExcel->start();
        $exportExcelFile = $exportExcel['files']['0']['filepath'];

        return response()->download($exportExcelFile);

    }

    public function websiteUserQuery($allResults = false)
    {
        $websiteUsersQuery = WebsiteUser::query();

        $websiteUsersQuery->where(function ($query) {
            $query->where('email', '!=', '__prepared_accounts_owner@microweber.bg');
            $query->where('email', '!=', '__prepared_accounts_owner__@microweber.bg');
        });

        $queryFilter = [];
        if (isset($this->filters['createdAt'])) {
            $queryFilter['createdAt'] = $this->filters['createdAt'];
        }
        if (isset($this->filters['keyword'])) {
            $queryFilter['keyword'] = $this->filters['keyword'];
        }
        if (isset($this->filters['dateBetween'])) {
            $queryFilter['dateBetween'] = $this->filters['dateBetween'];
        }
        if (!empty($queryFilter)) {
            $websiteUsersQuery->filter($queryFilter);;
        }

        if (isset($this->filters['isPublished']) && $this->filters['isPublished'] == 1) {
            $websiteUsersQuery->whereHas('websites', function ($query) {
                $query->where('is_published', 1);
            });
        }

        if (isset($this->filters['withoutWebsites']) && $this->filters['withoutWebsites'] == 1) {
            $websiteUsersQuery->whereDoesntHave('websites');
        }

        if (isset($this->filters['isDemo']) && $this->filters['isDemo'] == 1) {
            $websiteUsersQuery->where(function ($query) {
                $query->where('demo_started_at', '!=', null);
                $query->orWhere('demo_expired', 1);
            });
            $websiteUsersQuery->whereDoesntHave('orders');
            $websiteUsersQuery->whereDoesntHave('subscriptionManual');
            $websiteUsersQuery->whereDoesntHave('subscriptionStripe');
        }

        if (isset($this->filters['paymentsAt']) && strlen($this->filters['paymentsAt']) > 0) {
            $paymentsAt = $this->filters['paymentsAt'];
            $websiteUsersQuery->whereHas('orders', function ($query) use ($paymentsAt) {

                $fromDate = Carbon::parse(strtotime($paymentsAt))->format('Y-m-d') . ' 00:00:01';
                $toDate = Carbon::parse(strtotime($paymentsAt))->format('Y-m-d') . ' 23:59:59';
                $orderTable = app(Order::class)->getTable();

                if (!empty($fromDate) && !empty($toDate)) {
                    $query->where($orderTable . '.created_at', '>', $fromDate);
                    $query->where($orderTable . '.created_at', '<', $toDate);
                    $query->where($orderTable . '.is_paid', 1);
                }

            });
        }

        if (isset($this->filters['userId'])) {
            $websiteUsersQuery->where('id', $this->filters['userId']);
        }

        $websiteUsersQuery->orderBy('id', 'desc');

        if ($allResults) {
            return $websiteUsersQuery->get();
        }

        $users = $websiteUsersQuery->paginate(50);

        return $users;
    }

    public function render() {

        $users = $this->websiteUserQuery();

        return view('panel::admin.livewire.users-websites', [
            'users' => $users
        ]);
    }

    public function sendForgotPassword($userId) {
        $findUser = User::find($userId);
        if ($findUser) {
            $status = Password::sendResetLink(
                ['email'=>$findUser->email],
                function ($user, $token) {
                    (\DB::table('password_resets')
                        ->updateOrInsert(
                            ['email' => $user->email],
                            [
                                'token' => md5($token)
                            ]
                        ))
                        ? $user->sendPasswordResetNotification(md5($token))
                        : null;
                }
            );
            if ($status == Password::RESET_LINK_SENT) {
                $this->dispatchBrowserEvent('mw_success', ['message' => _e('Password reset link sent to your email.', true)]);
            } else if ($status == Password::RESET_THROTTLED) {
                $this->dispatchBrowserEvent('mw_error', ['message' => _e('Too many attempts. Please try again later.', true)]);
            } else {
                $this->dispatchBrowserEvent('mw_error', ['message' => _e('Something went wrong.', true)]);
            }

        }
    }
}
