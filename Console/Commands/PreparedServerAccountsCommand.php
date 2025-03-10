<?php
namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Illuminate\Console\Command;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerAccountPrepared;

class PreparedServerAccountsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create-prepared-server-accounts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create prepared server accounts';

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
        for ($i = 0; $i < 30; $i++) {

            $count = WebsiteServerAccountPrepared::count();
            if ($count > 30) {
                $this->error('We have enough prepared accounts');
                break;
            }

            $preparedAccountsOwner = \MicroweberPackages\User\Models\User::where('username', '__prepared_accounts_owner__')->first();
            if (!$preparedAccountsOwner) {
                $preparedAccountsOwner = new \MicroweberPackages\User\Models\User();
                $preparedAccountsOwner->username = '__prepared_accounts_owner__';
                $preparedAccountsOwner->email = '__prepared_accounts_owner__@microweber.bg';
                $preparedAccountsOwner->password = md5(uniqid() . time() . rand(111, 999));
                $preparedAccountsOwner->save();
            }

            $templateId = \MicroweberPackages\Modules\Panel\Models\WebsiteTemplate::first()->id;

            $name = rand(111111, 999999);
            $checkForWebsite = \MicroweberPackages\Modules\Panel\Models\Website::where('name', $name)->first();
            if ($checkForWebsite !== null) {
                $this->error('Website with name ' . $name . ' already exists');
                return;
            }

            $build = new \MicroweberPackages\Modules\Panel\WebsiteBuilder();
            $build->setName($name);
            $build->setUserId($preparedAccountsOwner->id);
            $build->setTemplateId($templateId);

            $buildStatus = $build->build();

            if (isset($buildStatus['success'])) {

                $serverAccountPrepared = new \MicroweberPackages\Modules\Panel\Models\WebsiteServerAccountPrepared();
                $serverAccountPrepared->website_id = $buildStatus['website_id'];
                $serverAccountPrepared->website_template_id = $templateId;
                $serverAccountPrepared->website_server_id = $buildStatus['website_server_id'];
                $serverAccountPrepared->user_id = $preparedAccountsOwner->id;
                $serverAccountPrepared->domain = $buildStatus['domain'];
                $serverAccountPrepared->status = 'success';
                $serverAccountPrepared->save();

                sleep(3);

                $findWebsite = \MicroweberPackages\Modules\Panel\Models\Website::where('id', $buildStatus['website_id'])->first();
                if ($findWebsite) {
                    $findWebsite->is_hidden = 1;
                    $findWebsite->save();
                }


                $this->info($serverAccountPrepared->domain . ' are created.');
            }

            sleep(4);
        }

        return 0;
    }
}
