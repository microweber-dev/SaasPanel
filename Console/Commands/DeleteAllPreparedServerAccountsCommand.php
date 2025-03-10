<?php
namespace MicroweberPackages\Modules\Panel\Console\Commands;

use Illuminate\Console\Command;
use MicroweberPackages\Modules\Panel\Models\Website;
use MicroweberPackages\Modules\Panel\Models\WebsiteServerAccountPrepared;
use MicroweberPackages\Modules\Panel\Server\Providers\Structures\ServerAccount;
use MicroweberPackages\User\Models\User;

class DeleteAllPreparedServerAccountsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete-all-prepared-server-accounts';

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

        $serverAccountsPrepared = WebsiteServerAccountPrepared::all();
        if ($serverAccountsPrepared) {

            foreach ($serverAccountsPrepared as $serverAccountPrepared) {

                $this->error('Deleting prepared server account: ' . $serverAccountPrepared->id);

                $serverAccountPrepared->status = 'deleted';
                $serverAccountPrepared->save();

                $findUser = User::where('id', $serverAccountPrepared->user_id)->first();
                $findWebsite = Website::where('id', $serverAccountPrepared->website_id)->first();

                $findCustomerAccountByEmail = $findWebsite->server->serverManager()->findCustomerAccountByEmail($findUser->email);

                if (!empty($findCustomerAccountByEmail)) {
                    $serverAccount = new ServerAccount();
                    $serverAccount->setCustomerAccount($findCustomerAccountByEmail);
                    $serverAccount->setDomain($findWebsite->domain);

                    $deleted = $findWebsite->server->serverManager()->deleteServerAccount($serverAccount);
                    if ($deleted) {
                        $this->info('Server account deleted');
                    } else {
                        $this->error('Cannot delete server account');
                    }

                    $findWebsite->delete();
                    $serverAccountPrepared->delete();

                } else {
                    $findWebsite->delete();
                    $serverAccountPrepared->delete();
                    $this->error('Cannot find customer account');
                }

            }
        }

        return 0;
    }
}
