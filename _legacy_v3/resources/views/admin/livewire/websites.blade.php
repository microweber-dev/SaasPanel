<div>
<div>

    <script>
        window.addEventListener('redirectOnNewTab', data => {
            let redirectUrl = data.detail;
            setTimeout(function () {
                $('#js-redirect-url').attr('href', redirectUrl);
            }, 300);
            setTimeout(function (){
                document.getElementById('js-redirect-url').click()
            }, 300);
        });
    </script>

    <a href="" target="_blank" id="js-redirect-url" style="display:none;">
        Redirecting...
    </a>

    @if(!empty($selectedIds))
        <div class="mt-4 mb-4">
            <b>{{count($selectedIds)}} items are selected</b>

            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Actions
                </button>
                <ul class="dropdown-menu">
                    <li><button wire:click="bulkClearCacheExecute" class="dropdown-item">Clear Cache</button></li>
                    <li><button wire:click="bulkSuspend" class="dropdown-item"><i class="fa fa-clock"></i> Suspend</button></li>
                    <li><button wire:click="bulkUnsuspend" class="dropdown-item"><i class="fa fa-rocket"></i> Unsuspend</button></li>
                    <li><button wire:click="bulkTerminate" class="dropdown-item"><i class="fa fa-times"></i> Terminate</button></li>
                    <li><button wire:click="bulkChangePackage" class="dropdown-item"><i class="fa fa-sort"></i> Change Package</button></li>
                </ul>
            </div>

        </div>
    @endif

    <div>
        Search: <br />
        <input type="text" class="form-control" wire:model="search">
        <br />
    </div>

    <div class="table-responsive-no">
        <table class="table">
            <thead>
            <th>

            </th>
            <th>#</th>
            <th></th>
            <th>Website Name</th>
            <th> </th>
            <th>User</th>
            <th>Domain</th>
            <th>Server</th>
            <th>Server Plan</th>
            <th>Action</th>
            </thead>
            <tbody>
            @foreach($websites as $website)
                <tr @if($website->is_for_termination) class="table-danger" @endif>
                    <td>
                        <input wire:model="selectedIds" type="checkbox" value="{{ $website->id }}" />
                    </td>
                    <td>{{$website->id}}</td>

                    <td>
                        @if(!empty($website->screenshot()))
                        <a href="https://{{$website->domain}}" target="_blank" target="_blank" style='display:inline-block; height: 100px ; width: 100px; background-repeat: no-repeat; background-size: contain; background-image: url("{{$website->screenshot()}}")'></a>

                        @endif

                            @if(!empty($website->templateName()))
<div>  <a href="https://{{$website->domain}}" target="_blank" class="btn-link"> {{ $website->templateName() }} </a></div>
                            @endif
                    </td>
                    <td>{{$website->name}}</td>
                    <td>

                        @if($website->is_for_termination)
                            <button wire:click="websiteUnMarkForTermination('{{$website->id}}')" class="btn btn-outline-warning">Un Mark for deletion</button>

                        @else
                            <button wire:click="websiteMarkForTermination('{{$website->id}}')" class="btn btn-outline-danger">Mark for deletion</button>
                        @endif
                    </td>
                    <td>
                        {{user_name($website->user_id)}} <br />
                        {{user_email($website->user_id)}} <br />
                    </td>
                    <td>{{$website->domain}}</td>
                    <td>{{$website->server_plan_id}}</td>
                    <td>{{$website->server_id}}</td>
                    <td>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Button group with nested dropdown">

                            <a href="https://{{$website->domain}}" target="_blank" class="btn btn-outline-primary">View</a>


                            <button wire:click="websiteLoginAsAdmin('{{$website->id}}')" class="btn btn-outline-success">Login as Admin</button>

                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><button wire:click="websiteSuspend('{{$website->id}}')" class="dropdown-item"><i class="fa fa-clock"></i> Suspend</button></li>
                                    <li><button wire:click="websiteUnsuspend('{{$website->id}}')" class="dropdown-item"><i class="fa fa-rocket"></i> Unsuspend</button></li>
                                    {{--
                                 <li><button wire:click="websiteTerminate" class="dropdown-item"><i class="fa fa-times"></i> Terminate</button></li>
                                 <li><button wire:click="websiteChangePackage" class="dropdown-item"><i class="fa fa-sort"></i> Change Package</button></li>--}}

                                    <li><button wire:click="websiteChangeDomain('{{$website->id}}')" class="dropdown-item"><i class="fa fa-sort"></i> Change Domain</button></li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div>
        {{$websites->links()}}
    </div>
</div>
</div>
