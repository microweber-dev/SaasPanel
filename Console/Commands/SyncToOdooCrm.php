<?php

namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\User\Models\User;

//require_once(__DIR__ . '/../../resources/lib/ripcord/ripcord_client.php');

class SyncToOdooCrm extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'panel:sync-to-odoo-crm';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync to Odoo CRM';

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
        $odooUrl = get_option('odoo_crm_url', 'panel');
        $odooUsername = get_option('odoo_crm_username', 'panel');
        $odooPassword = get_option('odoo_crm_password', 'panel');
        $odooDatabaseName = get_option('odoo_database_name', 'panel');

        if (!$odooPassword || !$odooUrl || !$odooDatabaseName || !$odooUsername) {
            $this->error('Odoo CRM API Key or URL is not set');
            return 0;
        }

        $url = rtrim($odooUrl, '/');
        $password = $odooPassword;
        $username = $odooUsername;
        $db = $odooDatabaseName;

        $common = \ripcord::client("$url/xmlrpc/2/common");
        $uid = $common->authenticate($odooDatabaseName, $username, $password, array());

        if (!$uid) {
            $this->error('Odoo authentication failed');
            return 0;
        }

//        // Fetch all local users
//        $findUsers = User::where('is_active', 1)->get();
//
//        if ($findUsers->isEmpty()) {
//            $this->error('No users found');
//            return 0;
//        }
        $models = \ripcord::client("$url/xmlrpc/2/object");


        $userRepo = new \MicroweberPackages\Modules\Panel\Repositories\PanelUserSegmentsRepository();
     //   $getNewSubscribers = $userRepo->getNewSubscribersForTheLastDays();
        $this->info('Fetching users');
        $getNewSubscribersWithDemoStarted = $userRepo->getNewSubscribersWithDemoStartedDaysAgo(3);
     //  dd($getNewSubscribersWithDemoStarted);
        $this->info('Fetching users DemoExpiringInDays 1');
        $getNewSubscribersWithDemoExpired1 = $userRepo->getNewSubscribersWithDemoExpiringInDays(1);
        $this->info('Fetching users DemoExpiringInDays 3');
        $getNewSubscribersWithDemoExpired3 = $userRepo->getNewSubscribersWithDemoExpiringInDays(3);
        $this->info('Fetching users DemoExpiringInDays 7');
        $getNewSubscribersWithDemoExpired7 = $userRepo->getNewSubscribersWithDemoExpiringInDays(7);

        $this->info('Fetching users without demo started 1');
        $getNewSubscribersWithoutDemoStartedDaysAgo1 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(1);

        $this->info('Fetching users without demo started 3');

        $getNewSubscribersWithoutDemoStartedDaysAgo3 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(3);
        $this->info('Fetching users without demo started 14');
        $getNewSubscribersWithoutDemoStartedDaysAgo14 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(14);
        $this->info('Fetching users without demo started 30');
        $getNewSubscribersWithoutDemoStartedDaysAgo30 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(30);

        $this->info('Fetching users without demo started 7');
        $getNewSubscribersWithoutDemoStartedDaysAgo7 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(7);
        $this->info('Fetching users inactive 30');
        $getInactiveSubscribersWhoHaventLoggedInDaysAgo = $userRepo->getInactiveSubscribersWhoHaventLoggedInDaysAgo(30);
        $this->info('Fetching users active non paying 30');
        $getActiveNonPayingUsersWhoLoggedInDaysAgo = $userRepo->getActiveNonPayingUsersWhoLoggedInDaysAgo(30);


        //   dd($getActiveNonPayingUsersWhoLoggedInDaysAgo);
        $this->info('Fetching users paid plans 14');
        $getSubscribersWithPaidPlans = $userRepo->getNewSubscribersWithPaidPlans(14);
//        dd($getSubscribersWithPaidPlans);
//        dd($getInactiveSubscribersWhoHaventLoggedInDaysAgo);
//        dd($getNewSubscribersWithoutDemoStartedDaysAgo);
//        dd($getNewSubscribersWithDemoExpired);
//        dd($getNewSubscribers);


        $userDataByCategory = [
            'Trial started' => $getNewSubscribersWithDemoStarted,
            'Trial expired' => $getNewSubscribersWithDemoExpired1,
            'Trial expires in 3 days' => $getNewSubscribersWithDemoExpired3,
            'Trial expires in 7 days' => $getNewSubscribersWithDemoExpired7,
            'Trial not started' => $getNewSubscribersWithoutDemoStartedDaysAgo1,
            'Trial not started 3 days' => $getNewSubscribersWithoutDemoStartedDaysAgo3,
            'Trial not started 7 days' => $getNewSubscribersWithoutDemoStartedDaysAgo7,
            'Trial not started 14 days' => $getNewSubscribersWithoutDemoStartedDaysAgo14,
            'Trial not started 30 days' => $getNewSubscribersWithoutDemoStartedDaysAgo30,
            'Paid users from 14 days ago' => $getSubscribersWithPaidPlans,
            'Non paid users logged in 30 days' => $getActiveNonPayingUsersWhoLoggedInDaysAgo,
            'Old users not logged in 30 days' => $getInactiveSubscribersWhoHaventLoggedInDaysAgo,
        ];
        $assgnedUsers = [];
        foreach ($userDataByCategory as $categoryName => $users) {


            $this->info('Users to category: ' . $categoryName . ' ' . count($users));

            foreach ($users as $user) {
                if (in_array($user->id, $assgnedUsers)) {
                    continue;
                }

                $assgnedUsers[] = $user->id;

                $this->info('Assigning user to category: ' . $categoryName . ' ' . $user->email);


                $this->odooAssignUserToCategoryId($categoryName, $models, $db, $uid, $password, $user);
            }
        }


        //    dd($assgnedUsers);


        //delete
        $cleaupCategories = [
            'New users',
            'Old users',
            'Old users active',
            'Old users inactive',
            'Trial started',
            'Trial expired',
            'Trial expires soon',
            'Paid users',

        ];
//        foreach ($cleaupCategories as $cleaupCategory){
//           $this->deleteOdooCategoryByName($cleaupCategory, $models, $db, $uid, $password);
//        }

        //    dd(3333);


        return 0;
    }

    private function deleteOdooCategoryByName($categoryName, $models, $db, $uid, $password)
    {


        $categoryExists = $models->execute_kw($db, $uid, $password, 'res.partner.category', 'search_count', array(
            array(array('name', '=', $categoryName))
        ));
        if ($categoryExists) {
            $categoryId = $models->execute_kw($db, $uid, $password, 'res.partner.category', 'search', array(
                array(array('name', '=', $categoryName))
            ));
            // Add code here to delete the category using $categoryId
        }
        $models->execute_kw($db, $uid, $password, 'res.partner.category', 'unlink', array($categoryId));


    }

    private function odooAssignUserToCategoryId($categoryName, $models, $db, $uid, $password, $findUser)
    {
        $categoryId = $categoryName;
        $user = $findUser;

        $lead_ids = $models->execute_kw($db, $uid, $password, 'res.partner', 'search', array(array(array('email', '=', $findUser->email))));

        if (empty($lead_ids)) {
            $name = $findUser->first_name . ' ' . $findUser->last_name;
            $email = $findUser->email;
            $id = $models->execute_kw($db, $uid, $password, 'res.partner', 'create', array(array('name' => $name, 'email' => $email)));
        } else {
            $id = $lead_ids[0];
        }
        $newContactId = $id;

        $categoryId = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

        $getWebsite = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)
            ->orderBy('id', 'desc')
            ->first();

        $domain = '';
        if ($getWebsite) {
            $domain = $getWebsite->domain;
        }

       // $fields = $models->execute_kw($db, $uid, $password, 'res.partner', 'fields_get', array(), array('attributes' => array('string', 'help', 'type')));


        $resp = $models->execute_kw($db, $uid, $password, 'res.partner', 'write', array(
            array($newContactId), // Partner IDs to update
            //   array('tag_ids' => array(array(4, $tagID))),
            array(
                'active' => true,
                'create_date' => date('Y-m-d H:i:s', strtotime($findUser->created_at)),
                'barcode' => 'user_id_mw_' . $findUser->id,
                'category_id' => $categoryId,
                'website' => $domain,
            ),
        ));


    }

    private function getOdooCategoryId($categoryName, $models, $db, $uid, $password)
    {


        $categoryExists = $models->execute_kw($db, $uid, $password, 'res.partner.category', 'search_count', array(
            array(array('name', '=', $categoryName))
        ));


        if (!$categoryExists) {
            // Create the category
            $categoryId = $models->execute_kw($db, $uid, $password, 'res.partner.category', 'create', array(
                array('name' => $categoryName)
            ));
            $categoryId = $models->execute_kw($db, $uid, $password, 'res.partner.category', 'search', array(
                array(array('name', '=', $categoryName))
            ));
            return $categoryId;
        } else {
            // If the category exists, retrieve its ID
            $categoryId = $models->execute_kw($db, $uid, $password, 'res.partner.category', 'search', array(
                array(array('name', '=', $categoryName))
            ));

            return $categoryId;
        }

    }


    /*
        public function handle()
        {
            $odooUrl = get_option('odoo_crm_url', 'panel');
            $odooUsername = get_option('odoo_crm_username', 'panel');
            $odooPassword = get_option('odoo_crm_password', 'panel');
            $odooDatabaseName = get_option('odoo_database_name', 'panel');

            if (!$odooPassword || !$odooUrl || !$odooDatabaseName || !$odooUsername) {
                $this->error('Odoo CRM API Key or URL is not set');
                return 0;
            }

            $url = rtrim($odooUrl, '/');
            $password = $odooPassword;
            $username = $odooUsername;
            $db = $odooDatabaseName;

            $common = \ripcord::client("$url/xmlrpc/2/common");
            $uid = $common->authenticate($odooDatabaseName, $username, $password, array());

            if (!$uid) {
                $this->error('Odoo authentication failed');
                return 0;
            }

            // Fetch all local users
            $findUsers = User::where('is_active', 1)->get();

            if ($findUsers->isEmpty()) {
                $this->error('No users found');
                return 0;
            }
            $models = \ripcord::client("$url/xmlrpc/2/object");


            $userRepo = new \MicroweberPackages\Modules\Panel\Repositories\PanelUserSegmentsRepository();
            $getNewSubscribers = $userRepo->getNewSubscribersForTheLastDays();
            $getNewSubscribersWithDemoStarted = $userRepo->getNewSubscribersWithDemoStartedDaysAgo(3);
            // dd($getNewSubscribersWithDemoStarted);

            $getNewSubscribersWithDemoExpired3 = $userRepo->getNewSubscribersWithDemoExpiringInDays(3);
            $getNewSubscribersWithDemoExpired1 = $userRepo->getNewSubscribersWithDemoExpiringInDays(1);
            $getNewSubscribersWithDemoExpired7 = $userRepo->getNewSubscribersWithDemoExpiringInDays(7);

            $getNewSubscribersWithoutDemoStartedDaysAgo = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(3);
            $getNewSubscribersWithoutDemoStartedDaysAgo14 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(14);
            $getNewSubscribersWithoutDemoStartedDaysAgo30 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(30);
            $getNewSubscribersWithoutDemoStartedDaysAgo7 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(7);
            $getNewSubscribersWithoutDemoStartedDaysAgo1 = $userRepo->getNewSubscribersWithoutDemoStartedDaysAgo(1);
            $getInactiveSubscribersWhoHaventLoggedInDaysAgo = $userRepo->getInactiveSubscribersWhoHaventLoggedInDaysAgo(30);
            $getSubscribersWithPaidPlans = $userRepo->getNewSubscribersWithPaidPlans(14);
    //        dd($getSubscribersWithPaidPlans);
    //        dd($getInactiveSubscribersWhoHaventLoggedInDaysAgo);
    //        dd($getNewSubscribersWithoutDemoStartedDaysAgo);
    //        dd($getNewSubscribersWithDemoExpired);
    //        dd($getNewSubscribers);


            $userDataByCategory = [
                'Trial started' => $getNewSubscribersWithDemoStarted,
                'Trial expired' => $getNewSubscribersWithDemoExpired1,
                'Trial expires in 3 days' => $getNewSubscribersWithDemoExpired3,
                'Trial expires in 7 days' => $getNewSubscribersWithDemoExpired7,
                'Trial not started' => $getNewSubscribersWithoutDemoStartedDaysAgo1,
                'Trial not started 3 days' => $getNewSubscribersWithoutDemoStartedDaysAgo,
                'Trial not started 7 days' => $getNewSubscribersWithoutDemoStartedDaysAgo7,
                'Trial not started 14 days' => $getNewSubscribersWithoutDemoStartedDaysAgo14,
                'Trial not started 30 days' => $getNewSubscribersWithoutDemoStartedDaysAgo30,
                'Paid users from 14 days ago' => $getSubscribersWithPaidPlans,
                'Old users not logged in 30 days' => $getInactiveSubscribersWhoHaventLoggedInDaysAgo,
    //            'Old users active' => [],
    //            'Old users inactive' => [],
    //
    //             'Trial expires soon' => [],
    //            'Paid users' => [],
            ];
            $assgnedUsers = [];
            foreach ($userDataByCategory as $categoryName => $users) {


                $this->info('Users to category: ' . $categoryName . ' ' . count($users));

                foreach ($users as $user) {
                    if (in_array($user->id, $assgnedUsers)) {
                        continue;
                    }

                    $assgnedUsers[] = $user->id;

                    $this->info('Assigning user to category: ' . $categoryName . ' ' . $user->email);


                    $this->odooAssignUserToCategoryId($categoryName, $models, $db, $uid, $password, $user);
                }
            }


            dd($assgnedUsers);


            //delete
            $cleaupCategories = [
                'New users',
                'Old users',
                'Old users active',
                'Old users inactive',
                'Trial started',
                'Trial expired',
                'Trial expires soon',
                'Paid users',

            ];
    //        foreach ($cleaupCategories as $cleaupCategory){
    //           $this->deleteOdooCategoryByName($cleaupCategory, $models, $db, $uid, $password);
    //        }

            dd(3333);

            $categoryName = 'New users';
            $categoryIdNew = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

            $categoryName = 'Old users';
            $categoryIdOldUsers = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

            $categoryName = 'Old users active';
            $categoryIdOldUsersActive = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

            $categoryName = 'Old users inactive';
            $categoryIdOldUsersInactive = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);


            $categoryName = 'Trial started';
            $categoryIdTrialStarted = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

            $categoryName = 'Trial expired';
            $categoryIdTrialExpired = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

            $categoryName = 'Trial expires soon';
            $categoryIdTrialExpiresSoon = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);

            $categoryName = 'Paid users';
            $categoryIdPaidUsers = $this->getOdooCategoryId($categoryName, $models, $db, $uid, $password);


            dd($categoryIdNew, $categoryIdTrialStarted, $categoryIdTrialExpired, $categoryIdTrialExpiresSoon);
            foreach ($findUsers as $findUser) {
                $categoryId = $categoryIdNew;
                $user = $findUser;

                $lead_ids = $models->execute_kw($db, $uid, $password, 'res.partner', 'search', array(array(array('email', '=', $findUser->email))));

                if (empty($lead_ids)) {
                    $name = $findUser->first_name . ' ' . $findUser->last_name;
                    $email = $findUser->email;
                    $id = $models->execute_kw($db, $uid, $password, 'res.partner', 'create', array(array('name' => $name, 'email' => $email)));
                } else {
                    $id = $lead_ids[0];
                }
                $newContactId = $id;

                if (!empty($user->demo_started_at)) {
                    $categoryId = $categoryIdTrialStarted;
                }
                if (!empty($user->demo_started_at) and !empty($user->demo_expired_at)) {
                    //check if expored in a week
                    if (strtotime($user->demo_expired_at) < strtotime('+7 days')) {
                        $categoryId = $categoryIdTrialExpiresSoon;
                    }
                }
                if (!empty($user->demo_expired) and intval($user->demo_expired) == 1) {
                    $categoryId = $categoryIdTrialExpired;
                }
                if (!empty($user->demo_expired_at) and strtotime($user->demo_expired_at) < strtotime('now')) {
                    $categoryId = $categoryIdTrialExpired;
                }

                if (!empty($user->created_at) and strtotime($user->created_at) < strtotime('-1 month')) {
                    //  $categoryId = $categoryIdOldUsers;
                    if (!empty($user->last_login) and strtotime($user->last_login) > strtotime('-1 month')) {
                        $categoryId = $categoryIdOldUsersActive;
                    } else {
                        $categoryId = $categoryIdOldUsersInactive;
                    }
                }


                if (user_is_subscribed_to_plan_sku($user->id, 'hosting')) {
                    $categoryId = $categoryIdPaidUsers;
                }


                $resp = $models->execute_kw($db, $uid, $password, 'res.partner', 'write', array(
                    array($newContactId), // Partner IDs to update
                    //   array('tag_ids' => array(array(4, $tagID))),
                    array(
                        'active' => true,
                        'create_date' => date('Y-m-d H:i:s', strtotime($findUser->created_at)),
                        // 'barcode' => 'free_trial',
                        'category_id' => $categoryId,
                    ),
                ));

                dump($newContactId, $resp, $findUser->email);

                // Add the created contact to the mailing list
                // Fetch the email of the created contact

                //  $partner = $models->execute_kw($db, $uid, $password, 'res.partner', 'read', array($newContactId), array('fields' => array('email')));
                $partnerId = $newContactId;
                $mailing_list_id = '3';


    //            if (!empty($newContactId)) {
    //                $viewExternalId = 'mass_mailing.view_mail_mass_mailing_search';
    //
    //                $addToListExec = $models->execute_kw($db, $uid, $password, 'mailing.mailing', 'write', array(
    //                    array($partnerId), // Partner IDs to update
    //                    array('campaign_id' => $mailing_list_id),
    //                ));
    //
    //                // Output the result (optional)
    //                dump($addToListExec);
    //
    ////
    ////                // Create a new contact
    ////
    ////                // Add the created contact to the mailing list
    ////                     // Fetch the email of the created contact
    ////
    ////                    // If email is found, add to the mailing list
    ////                    if ($partner && $partner[0]['email']) {
    ////                        // Replace 'your_mailing_list_id' with the actual ID of your mailing list
    ////                        $mailingListId =$mailing_list_id;
    ////
    ////                        // Write the mailing list ID to the contact's record
    ////                        $addToListExec = $models->execute_kw($db, $uid, $password, 'mail.mass_mailing.contact', 'write', array(array($newContactId), array('mailing_list_ids' => array(array(4, $mailingListId)))));
    ////                    }
    //
    //
    //            }


                // Output the user's email (for debugging)
                //        dump($addToListExec);
                dump($findUser->email);
            }


            dd(222); // This line seems to be a debug statement, you may remove it

            return 0;
        }*/
}
