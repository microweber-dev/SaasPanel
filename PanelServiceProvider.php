<?php

namespace MicroweberPackages\Modules\Panel;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use MicroweberPackages\Modules\Admin\ImportExportTool\ModuleMigrator;
use Modules\SaasPanel\Console\Commands\ClearAllWebsitesCache;
use Modules\SaasPanel\Console\Commands\DeleteAllPreparedServerAccountsCommand;
use Modules\SaasPanel\Console\Commands\FixSSLForCustomWebsites;
use Modules\SaasPanel\Console\Commands\PreparedServerAccountsCommand;
use Modules\SaasPanel\Console\Commands\ProcessMails;
use Modules\SaasPanel\Console\Commands\SuspendExpiredDemoWebsites;
use Modules\SaasPanel\Console\Commands\SyncToOdooCrm;
use Modules\SaasPanel\Console\Commands\TakeWebsitesScreenshots;
use Modules\SaasPanel\Console\Commands\TerminateExpiredSuspendedWebsites;
use Modules\SaasPanel\Console\Commands\TerminateMarkedWebsites;
use Modules\SaasPanel\Http\Livewire\Admin\AdminErrorModal;
use Modules\SaasPanel\Http\Livewire\Admin\AdminSuccessModal;
use Modules\SaasPanel\Http\Livewire\Admin\AdminAskForPassword;
use Modules\SaasPanel\Http\Livewire\Admin\SystemEmailEditModal;
use Modules\SaasPanel\Http\Livewire\Admin\SystemEmails;
use Modules\SaasPanel\Http\Livewire\Admin\UserPreview;
use Modules\SaasPanel\Http\Livewire\Admin\UsersWebsites;
use Modules\SaasPanel\Http\Livewire\Admin\Install;
use Modules\SaasPanel\Http\Livewire\Admin\NewServerModal;
use Modules\SaasPanel\Http\Livewire\Admin\PreparedAccounts;
use Modules\SaasPanel\Http\Livewire\Admin\Servers;
use Modules\SaasPanel\Http\Livewire\Admin\Settings;
use Modules\SaasPanel\Http\Livewire\Admin\UsersWebsitesFiltersComponent;
use Modules\SaasPanel\Http\Livewire\Admin\WebsiteChangeDomainModal;
use Modules\SaasPanel\Http\Livewire\Admin\WebsiteChangePackageModal;
use Modules\SaasPanel\Http\Livewire\Admin\Websites;
use Modules\SaasPanel\Http\Livewire\Admin\WebsiteSuspendModal;
use Modules\SaasPanel\Http\Livewire\Admin\WebsiteUnsuspendModal;
use Modules\SaasPanel\Http\Livewire\Auth\ForgotPassword;
use Modules\SaasPanel\Http\Livewire\Auth\Login;
use Modules\SaasPanel\Http\Livewire\Auth\Register;
use Modules\SaasPanel\Http\Livewire\User\UserActivateFreeTrial;
use Modules\SaasPanel\Http\Livewire\User\UserAffiliate;
use Modules\SaasPanel\Http\Livewire\User\UserAskForPassword;
use Modules\SaasPanel\Http\Livewire\User\UserChangePassword;
use Modules\SaasPanel\Http\Livewire\User\UserErrorModal;
use Modules\SaasPanel\Http\Livewire\User\UserLicenses;
use Modules\SaasPanel\Http\Livewire\User\UserLogoutModal;
use Modules\SaasPanel\Http\Livewire\User\UserPlans;
use Modules\SaasPanel\Http\Livewire\User\UserPlansInformative;
use Modules\SaasPanel\Http\Livewire\User\UserProfile;
use Modules\SaasPanel\Http\Livewire\User\UserSuccessModal;
use Modules\SaasPanel\Http\Livewire\User\UserSwapPlanModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteChangeDomainModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteSetupWithAiAssistant;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteSSLSettingsModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteCreateModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteDeleteModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteRenameModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsites;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteTemplatePreview;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteTemplates;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteTemplatesV2;
use Modules\SaasPanel\Http\Livewire\Admin\WebsiteTransferModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteTransferModal;
use Modules\SaasPanel\Http\Livewire\User\UserWebsiteUnpublishedPreview;

class PanelServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom((__DIR__) . '/migrations/');

        $this->loadViewsFrom( __DIR__. '/resources/views/components', 'panel');

        Livewire::component('panel::admin-install', Install::class);

        Livewire::component('panel::admin-new-server-modal', NewServerModal::class);
        Livewire::component('panel::admin-website-change-package', WebsiteChangePackageModal::class);
        Livewire::component('panel::admin-website-change-domain', WebsiteChangeDomainModal::class);
        Livewire::component('panel::admin-website-transfer-modal', WebsiteTransferModal::class);
        Livewire::component('panel::admin-website-suspend', WebsiteSuspendModal::class);
        Livewire::component('panel::admin-website-unsuspend', WebsiteUnsuspendModal::class);
        Livewire::component('panel::admin-prepared-accounts', PreparedAccounts::class);
        Livewire::component('panel::admin-settings', Settings::class);
        Livewire::component('panel::admin-servers', Servers::class);
        Livewire::component('panel::admin-system-emails', SystemEmails::class);
        Livewire::component('panel::admin-system-email-edit-modal', SystemEmailEditModal::class);
        //Livewire::component('panel::admin-websites', Websites::class);
        Livewire::component('panel::admin-users-websites', UsersWebsites::class);
        Livewire::component('panel::admin-users-websites-filters', UsersWebsitesFiltersComponent::class);
        Livewire::component('panel::admin-user-preview', UserPreview::class);

        Livewire::component('admin-ask-for-password', AdminAskForPassword::class);
        Livewire::component('admin-success-modal', AdminSuccessModal::class);
        Livewire::component('admin-error-modal', AdminErrorModal::class);

        Livewire::component('panel::user-websites', UserWebsites::class);
        Livewire::component('panel::user-website-templates', UserWebsiteTemplates::class);
        Livewire::component('panel::user-website-template-preview', UserWebsiteTemplatePreview::class);
        Livewire::component('panel::user-plans', UserPlans::class);
        Livewire::component('panel::user-licenses', UserLicenses::class);
        Livewire::component('panel::user-affiliate', UserAffiliate::class);
        Livewire::component('panel::user-plans-informative', UserPlansInformative::class);
        Livewire::component('panel::user-profile', UserProfile::class);
        Livewire::component('panel::user-change-password', UserChangePassword::class);
        Livewire::component('panel::user-logout', UserLogoutModal::class);
        Livewire::component('panel::user-swap-plan', UserSwapPlanModal::class);
        Livewire::component('panel::user-activate-free-trial', UserActivateFreeTrial::class);
        Livewire::component('panel::user-website-create', UserWebsiteCreateModal::class);
        Livewire::component('panel::user-website-rename', UserWebsiteRenameModal::class);
        Livewire::component('panel::user-website-delete', UserWebsiteDeleteModal::class);
        Livewire::component('panel::user-website-transfer', UserWebsiteTransferModal::class);
        Livewire::component('panel::user-website-change-domain', UserWebsiteChangeDomainModal::class);
        Livewire::component('panel::user-website-ssl-settings', UserWebsiteSSLSettingsModal::class);
        //Livewire::component('panel::user-website-setup-with-ai-assistant', UserWebsiteSSLSettingsModal::class);
        Livewire::component('panel::user-website-setup-with-ai-assistant', UserWebsiteSetupWithAiAssistant::class);

        Livewire::component('panel::user-website-unpublished-preview', UserWebsiteUnpublishedPreview::class);

        Livewire::component('panel::auth-login', Login::class);
        Livewire::component('panel::auth-register', Register::class);
        Livewire::component('panel::auth-forgot-password', ForgotPassword::class);

        Livewire::component('user-ask-for-password', UserAskForPassword::class);
        Livewire::component('user-success-modal', UserSuccessModal::class);
        Livewire::component('user-error-modal', UserErrorModal::class);

//        app()->mail_templates->registerMailTemplatePath(normalize_path((__DIR__) . '/resources/views/emails'));
    }

    public function register()
    {

        $this->loadRoutesFrom((__DIR__) . '/routes/assets.php');
        $this->loadRoutesFrom((__DIR__) . '/routes/api.php');
        $this->loadRoutesFrom((__DIR__) . '/routes/admin.php');
        $this->loadRoutesFrom((__DIR__) . '/routes/user.php');

        if (is_cli()) {
            $this->commands(PreparedServerAccountsCommand::class);
            $this->commands(DeleteAllPreparedServerAccountsCommand::class);
            $this->commands(ClearAllWebsitesCache::class);
            $this->commands(TakeWebsitesScreenshots::class);
            $this->commands(TerminateMarkedWebsites::class);
            $this->commands(FixSSLForCustomWebsites::class);
            $this->commands(ProcessMails::class);
            $this->commands(SuspendExpiredDemoWebsites::class);
            $this->commands(TerminateExpiredSuspendedWebsites::class);
            $this->commands(SyncToOdooCrm::class);
        }

        View::addNamespace('panel', normalize_path((__DIR__) . '/resources/views'));

        $this->app->singleton('panel_migrator', function ($app) {
            $repository = $app['migration.repository'];
            return new ModuleMigrator($repository, $app['db'], $app['files'], $app['events']);
        });

    }



}
