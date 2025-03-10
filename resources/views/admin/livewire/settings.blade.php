<div class="row" style="padding-top:20px">
    <div class="col-md-6">

        <div class="form-group">
            <label class="control-label d-block">{{  _e("Build Websites with ") }}</label>
            <select wire:model="settings.default_website_server_id" class="form-control">
                <option value="">Select server</option>
                @foreach($servers as $server)
                    <option value="{{$server->id}}">{{$server->name}}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="control-label d-block">{{  _e("Default Server Plan") }}</label>
                    @if(!empty($this->serverPlans))
                        <select wire:model="settings.default_website_server_plan_id" class="form-control">
                            @foreach($this->serverPlans as $serverPlan)
                                <option value="{{$serverPlan->id}}">{{$serverPlan->name}}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
            </div>
            <div class="col-md-6 pt-4">
                <div wire:loading="refreshWebsiteServerPlans" wire:target="refreshWebsiteServerPlans">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
                <button type="button" wire:click="refreshWebsiteServerPlans()" class="btn btn-outline-success">Refresh
                    Plans
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div><b>Website free domains</b></div>
                <span>Domains mut be seperated with comma. (.yoursite.com, .mysite.com)</span>
                <input type="text" class="form-control" wire:model="settings.website_free_sub_domains"/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Brand Name:</b></div>
                <span>
                    Your brand name. ({{get_option('brand_name', 'panel')}})
                </span>
                <input type="text" class="form-control" wire:model="settings.brand_name"/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Cname DNS:</b></div>
                <span>
                    Your cname dns. (sites.microweberdns.com)
                </span>
                <input type="text" class="form-control" wire:model="settings.cname_dns"/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Support Url:</b></div>
                <span>
                    Your support url. (https://yourdomain.com/support)
                </span>
                <input type="text" class="form-control" wire:model="settings.support_url"/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Support Email:</b></div>
                <span>
                    Your support email. (info@support.com)
                </span>
                <input type="text" class="form-control" wire:model="settings.support_email"/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Package Manager URL:</b></div>
                <span>
                    Your package manager url. (https://yourdomain.com/package-manager)
                </span>
                <input type="text" class="form-control" wire:model="settings.package_manager_url"/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Inject Scripts in User Website (Admin Panel)</b></div>
                <span>You can include analystic or other script in user website admin panel.</span>
                <textarea class="form-control"
                          wire:model.lazy="settings.inject_script_user_website_admin_panel"></textarea>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Inject Scripts in User Website (LiveEdit)</b></div>
                <span>You can include analystic or other script in user website live edit.</span>
                <textarea class="form-control"
                          wire:model.lazy="settings.inject_script_user_website_live_edit"></textarea>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Inject Scripts in User Website (Frontend)</b></div>
                <span>You can include analystic or other script in user website frontend.</span>
                <textarea class="form-control"
                          wire:model.lazy="settings.inject_script_user_website_frontend"></textarea>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Inject Scripts in User Website (Frontend When Is Logged)</b></div>
                <span>You can include analystic or other script in user frontend when is logged.</span>
                <textarea class="form-control"
                          wire:model.lazy="settings.inject_script_user_website_frontend_logged"></textarea>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>Inject Scripts External Ads in User Website (Frontend When Is Logged)</b></div>
                <span>You can include analystic or other script in user frontend when is logged.</span>
                <textarea class="form-control"
                          wire:model.lazy="settings.inject_script_external_ads_user_website_frontend"></textarea>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div><b>Odoo CRM URL</b></div>
                <input type="text" class="form-control" wire:model="settings.odoo_crm_url"/>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div><b>Odoo CRM Username</b></div>
                <input type="text" class="form-control" wire:model="settings.odoo_crm_username"/>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div><b>Odoo CRM Password</b></div>
                <input type="password" class="form-control" wire:model="settings.odoo_crm_password"/>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div><b>Odoo Database name</b></div>
                <input type="text" class="form-control" wire:model="settings.odoo_database_name"/>
            </div>
        </div>


        <div class="row mt-4">
            <div class="col-md-12">
                <div><b>FAQ:</b></div>
                <span>
                    FAQ details.
                </span>
                <textarea class="form-control" wire:model="settings.faq"></textarea>
            </div>
        </div>

    </div>
</div>
