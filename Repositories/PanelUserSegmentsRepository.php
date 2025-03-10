<?php

namespace MicroweberPackages\Modules\Panel\Repositories;

use MicroweberPackages\User\Models\User;

class PanelUserSegmentsRepository
{

    public $userIsPayingCache = [];
    public function getNewSubscribersForTheLastDays($days = 30)
    {
        $createdBefore = "{$days} days ago";
        $createdBefore = date('Y-m-d H:i:s', strtotime($createdBefore));
        $findUsers = User::where('created_at', '>', $createdBefore)
            ->where('is_active', 1)
            ->get();
        return $findUsers;
    }

    public function getNewSubscribersWithoutDemoStartedDaysAgo($days = 14)
    {
        $createdBefore = "{$days} days ago";
        $createdBefore = date('Y-m-d H:i:s', strtotime($createdBefore));
        $findUsers = User::where('created_at', '>', $createdBefore)
            //      ->where('is_active', 1)
            ->whereNull('demo_started_at')
            ->get();
        //
        $results = [];
        foreach ($findUsers as $findUser) {
            if (empty($user->demo_started_at)) {
                if (!$this->userIsPaying($findUser->id)) {
                    $results[] = $findUser;
                }
            }
        }
        return $results;
    }

    public function getActiveNonPayingUsersWhoLoggedInDaysAgo($days = 30)
    {
        $loggedBefore = "{$days} days ago";
        $loggedBefore = date('Y-m-d H:i:s', strtotime($loggedBefore));

        $findUsers = User::where('last_login', '>', $loggedBefore)
             ->where('is_active', 1)
            ->get();

        $results = [];

        foreach ($findUsers as $findUser) {

            if (!$this->userIsPaying($findUser->id)) {

                $results[] = $findUser;
            }

        }
        return $results;

    }

    public function getInactiveSubscribersWhoHaventLoggedInDaysAgo($days = 45)
    {
        $loggedBefore = "{$days} days ago";
        $loggedBefore = date('Y-m-d H:i:s', strtotime($loggedBefore));


        $findUsers = User::where('last_login', '<', $loggedBefore)
            ->where('is_active', 1)
            ->get();

        $results = [];
        foreach ($findUsers as $findUser) {
           // if (!$this->userIsPaying($findUser->id)) {

                $results[] = $findUser;
          //  }

        }
        return $results;


    }

    public function getNewSubscribersWithDemoStartedDaysAgo($days = 14)
    {
        $createdBefore = "{$days} days ago";
        $createdBefore = date('Y-m-d H:i:s', strtotime($createdBefore));
        $findUsers = User::where('demo_started_at', '>', $createdBefore)
            ->where('demo_expired_at', '>', date('Y-m-d H:i:s', strtotime('+1 day')))
            ->whereNotNull('demo_started_at')
            //   ->where('is_active', 1)
            ->get();

        $results = [];
        foreach ($findUsers as $findUser) {
            if (!$this->userIsPaying($findUser->id)) {

                $results[] = $findUser;
            }

        }
        return $results;
    }

    public function getNewSubscribersWithDemoExpiringInDays($days = 3)
    {
        $expiredBefore = "{$days} days ago";
        $createdBefore = date('Y-m-d H:i:s', strtotime($expiredBefore));
        $findUsers = User::where('demo_expired_at', '>', $createdBefore)
            ->where('demo_expired_at', '<', date('Y-m-d H:i:s', strtotime('+1 day')))
            ->whereNotNull('demo_expired_at')
            ->get();

        $results = [];
        foreach ($findUsers as $findUser) {
            if (!$this->userIsPaying($findUser->id)) {
                $results[] = $findUser;
            }

        }
        return $results;
    }

    public function getNewSubscribersWithPaidPlans($days = 14)
    {
        $createdBefore = "{$days} days ago";
        $createdBefore = date('Y-m-d H:i:s', strtotime($createdBefore));
        $findUsers = User::where('created_at', '>', $createdBefore)
            // ->where('is_active', 1)
            ->get();

        $results = [];
        foreach ($findUsers as $findUser) {
            if ($this->userIsPaying($findUser->id)) {
                $results[] = $findUser;
            }
        }
        return $results;
    }

    private function userIsPaying($useId)
    {
        if(isset($this->userIsPayingCache[$useId])){
            return $this->userIsPayingCache[$useId];
        }
        $this->userIsPayingCache[$useId] = false;

        if (user_is_subscribed_to_plan_group_sku($useId, 'hosting')) {
            $this->userIsPayingCache[$useId] = true;
            return true;
        }
        if (user_is_subscribed_to_plan_group_sku($useId, 'license')) {
            $this->userIsPayingCache[$useId] = true;
            return true;
        }
    }
}
