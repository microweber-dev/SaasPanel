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
        <div class="mt-4 mb-2">
            <b>{{count($selectedIds)}} items are selected</b>

            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    Actions
                </button>
                <ul class="dropdown-menu">
                    <li><button wire:click="bulkCancel" class="dropdown-item"><i class="fa fa-clock"></i> Cancel</button></li>
                </ul>
            </div>
        </div>
    @endif

    <div class="mb-2">
        <button wire:click="exportWebsites" class="btn btn-outline-primary">
            <span wire:loading.remove wire:target="exportWebsites">Export Websites</span>
            <span wire:loading wire:target="exportWebsites">
               <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
               Exporting....
            </span>
        </button>
    </div>

    <div class="">
        <table class="table">
            <thead>
            <th>
                #
            </th>
            <th>UserId#</th>
            <th>Email</th>
            <th>Websites</th>
            <th>Subscription</th>
            <th>Created</th>
            <th>Action</th>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>
                        <input wire:model="selectedIds" type="checkbox" value="{{ $user->id }}" />
                    </td>
                    <td>{{$user->id}}</td>
                    <td>{{$user->email}}</td>

                    <td>
                        @php
                        $findWebsites = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)->get();
                        if($findWebsites->count() > 0) {
                            foreach($findWebsites as $website) {
                                @endphp

                                <div class="btn-group btn-group-sm mt-1" role="group" aria-label="Button group with nested dropdown">
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            {{$website->domain}}
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="https://{{$website->domain}}" target="_blank" class="dropdown-item">
                                                    View
                                                </a>
                                                <button class="dropdown-item" wire:click="$emit('openModal', 'panel::admin-website-transfer-modal', {{ json_encode(["websiteId" => $website->id]) }})">
                                                    Transfer Website
                                                </button>
                                                <button class="dropdown-item" wire:click="loginAsAdminExecute('{{$website->id}}')">Login as Admin</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                @php
                            }
                        } else {
                            echo '<span class="text-danger">No website</span>';
                        }
                        @endphp
                    </td>
                    <td>
                        @php
                            $activeSubscription = getUserActiveSubscriptionPlanBySKU($user->id, 'hosting');
                            if($activeSubscription) {
                                echo "<b>" . $activeSubscription['name'] . "</b>";
                            } else {
                                echo '<span class="text-danger">Not yet</span>';
                            }
                        @endphp
                    </td>

                    <td>
                        {{$user->created_at->format('d/m/Y')}}
                    </td>

                    <td>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Button group with nested dropdown">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-dark dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a href="{{route('admin.panel.user-preview', $user->id)}}" target="_blank" class="dropdown-item">
                                            View
                                        </a>
                                        <button class="dropdown-item" wire:click="sendForgotPassword('{{$user->id}}')">
                                            Send Forgot Password
                                        </button>
                                        <button class="dropdown-item" wire:click="$emit('openModal', 'billing::user-subscription-edit-modal', {{ json_encode(["userId" => $user->id]) }})">
                                             Edit Subscription
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div>
            Total results: {{$users->total()}}
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{$users->links('livewire::bootstrap')}}
    </div>

</div>
