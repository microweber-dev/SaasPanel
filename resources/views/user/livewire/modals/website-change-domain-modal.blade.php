<div>
    <div id="js-website-change-domain-modal">
        <div class="modal-header">
            <h5 class="modal-title">Change website domain</h5>
            <button type="button" class="btn-close mw-process-close-modal-button" wire:click="$emit('closeModal')"></button>
        </div>
        <div class="modal-body" style="overflow:auto;max-height: calc(100vh - 200px)">

            <div class="mb-3">
                <label class="control-label d-block">{{  _e("Domain Type") }}</label>
                <select class="form-control form-select" wire:model="domainType">
                    <option value="free_domain">{{ _e("Free") }}</option>
                    <option value="custom">{{ _e("Custom") }}</option>
                </select>
            </div>

            <div class="input-group mb-3" @if($domainType == 'custom') style="display: none" @endif>
                <input type="text" class="form-control" wire:model="freeDomainName" placeholder="Domain Name">
                <select class="form-control form-select" wire:model="freeDomain">
                    @foreach($freeDomains as $freeDomain)
                    <option value="{{$freeDomain}}">{{$freeDomain}}</option>
                    @endforeach
                </select>
            </div>
            @if($domainType == 'custom' and !user_can_use_custom_domain())
                <div class="text-danger mt-4 mb-4">
                    {{ _e("You can't use custom domain. Please upgrade your plan.") }}
                    <br>
                    <br>
                    <a href="<?php print site_url('projects/plans') ?>"
                       class="btn btn-outline-primary d-flex w-100 justify-content-center align-items-center me-0" >Change plan</a>
                </div>


            @else

            <div @if($domainType == 'free_domain') style="display: none" @endif>
                <label class="control-label d-block">{{  _e("Custom Domain") }}</label>
                <input type="text" wire:model="customDomain" class="form-control" />
            </div>

            <div @if($domainType == 'free_domain' || $confirm) style="display: none" @endif>

                <div class="text-danger mt-4 mb-4">
                    Please first login to your domain provider and add the DNS entries!
               </div>
            </div>

                <div @if($domainType == 'free_domain') style="display: none" @endif>
                    <table class="table table-bordered">
                        <thead>
                        <tr>
                            <th scope="col">Type</th>
                            <th scope="col">Host</th>
                            <th scope="col">Value</th>
                            <th scope="col">TTL</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>
                                CNAME
                            </td>
                            <td>
                                @if(empty($customDomain))
                                    example.com
                                @else
                                    {{$customDomain}}
                                @endif
                            </td>
                            <td>
                                @php
                                    $cnameDns = get_option('cname_dns', 'panel');
                                @endphp
                                @if($cnameDns)
                                    {{$cnameDns}}
                                @else
                                sites.microweberdns.com
                                @endif
                            </td>
                            <td>Automatic</td>
                        </tr>
                        <tr>
                            <td>A</td>
                            <td>www</td>
                            <td>
                                @if(empty($customDomain))
                                    yoursite.com
                                @else
                                    {{$customDomain}}
                                @endif
                            </td>
                            <td>Automatic</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            @if ($confirm)

                <div class="alert alert-info">
                    <h5>Changing the domain nameservers will take up to 24 hours to take effect. </h5>
                    When you connect a custom domain to your site using DNS, you're changing its DNS (Domain Name System) settings. These changes can take anywhere between 24 and 72 hours to start working properly. Domain providers refer to this waiting period as "propagation time," or the time it takes for changes to update throughout the web.
                    <br />
                    <br />
                    <button type="button" wire:click="confirmChangeDomain" class="btn btn-primary d-flex w-100 justify-content-center align-items-center me-0">
                        <div wire:loading wire:target="confirmChangeDomain">
                            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  &nbsp;
                        </div> Yes, change domain
                    </button>
                </div>
            @else
            <button type="button" wire:click="confirm" class="btn btn-primary d-flex w-100 justify-content-center align-items-center me-0">
                <div wire:loading wire:target="confirm">
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>  &nbsp;
                </div> Change
            </button>
            @endif

            @endif


        </div>
    </div>
</div>
