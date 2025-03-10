@if(!$user)
    <h2>User not found</h2>
@else

<div>
    <div class="row">
        <div class="col-md-12">
            <a href="{{route('admin.panel.index')}}" class="btn btn-outline-primary btn-sm mb-3">
                <i class="fa fa-arrow-left"></i> &nbsp; Back to Panel
            </a>
        </div>


    <div class="col-md-12">
        <label class="main-pages-title">User Information</label>
        <table class="table table-bordered">
            <tr>
                <td>Full Name</td>
                <td>{{$user->displayName()}}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{{$user->email}}</td>
            </tr>
            <tr>
                <td>Phone</td>
                <td>{{$user->phone}}</td>
            </tr>

            <tr>
                <td>Created</td>
                <td>{{$user->created_at->format('d/m/Y')}}</td>
            </tr>

        </table>
    </div>

        <div class="col-md-12 mt-4">
            <label class="main-pages-title">User Websites</label>
            <table class="table table-bordered">
                <tr>
                    <!--                <td>Screenshot</td>-->
                    <td>Domain</td>
                    <td>Name</td>
                    <td>Created</td>
                    <td>Expires</td>
                    <td>Template</td>
                    <td>Server</td>
                    <td>Publish</td>
                    <td>Status</td>
                    <td>Actions</td>
                </tr>
                @php
                    $findWebsites = \MicroweberPackages\Modules\Panel\Models\Website::where('user_id', $user->id)->get();
                    if($findWebsites->count() > 0) {
                        foreach($findWebsites as $website) {
                @endphp

                <tr>
                <!--                <td>
                    {{$website->screenshot()}}
                    </td>-->
                    <td>
                        <a href="https://{{$website->domain}}" target="_blank">
                            {{$website->domain}}
                        </a>
                    </td>
                    <td>
                        {{$website->name}}
                    </td>
                    <td>
                        {{$website->created_at->format('d/m/Y')}}
                    </td>
                    <td>

                    </td>
                    <td>
                        {{$website->templateName()}}
                    </td>
                    <td>
                        {{$website->server()->first()->name}}
                    </td>
                    <td>
                        @if ($website->is_published == 1)
                            <span class="badge badge-success">Published</span>
                        @else
                            <span class="badge badge-warning">Unpublished</span>
                        @endif
                    </td>
                    <td>
                        @if ($website->status == 'suspended')
                            <span class="badge badge-warning">Suspended</span>
                        @else
                            ...
                        @endif
                    </td>
                    <td>
                        ...
                    </td>
                </tr>

                @php
                    }
                } else {
                    echo '<span class="text-danger">No website</span>';
                }
                @endphp
            </table>
        </div>



        <div class="col-md-12 mt-4">
            <div style="display:flex;gap:4px;">
            <label class="main-pages-title">User Subscription</label>
                <button class="btn btn-sm btn-outline-primary" wire:click="$emit('openModal', 'billing::user-subscription-edit-modal', {{ json_encode(["userId" => $user->id]) }})">
                    Edit Subscription
                </button>
            </div>

        @php

            $activeSubscription = getUserActiveSubscriptionPlanBySKU($user->id, 'hosting');
            $fullSubscription = \MicroweberPackages\Billing\Models\Stripe\Subscription::where('subscription_customer_id', $user->customer->id)->first();
            if($activeSubscription) {
                $findSubscriptionCustomer = \MicroweberPackages\Billing\Models\Stripe\SubscriptionCustomer::where('id', $user->customer->id)->first();

        @endphp

        <table class="table table-condensed">

            @if ($fullSubscription)

                <tr>
                    <td>Name</td>
                    <td>{{$activeSubscription['name']}}</td>
                </tr>
<!--                <tr>
                    <td>SKU</td>
                    <td>{{$activeSubscription['sku']}}</td>
                </tr>-->
<!--                <tr>
                    <td>Discount</td>
                    <td>{{$activeSubscription['discount_price']}}</td>
                </tr>-->
<!--                <tr>
                    <td>Save</td>
                    <td>{{$activeSubscription['save_price']}}</td>
                </tr>-->
                <tr>
                    <td>Interval</td>
                    <td>{{$activeSubscription['billing_interval']}}</td>
                </tr>
<!--                <tr>
                    <td>Provider</td>
                    <td>{{$activeSubscription['remote_provider']}}</td>
                </tr>-->
                <tr>
                    <td>Stripe ID</td>
                    <td>{{$fullSubscription->stripe_id}}</td>
                </tr>
                @if($findSubscriptionCustomer)
                <tr>
                    <td>Stripe Customer ID</td>
                    <td>{{$findSubscriptionCustomer->stripe_id}}</td>
                </tr>
                @endif
                <tr>
                    <td>Stripe Status</td>
                    <td>
                        @if($fullSubscription->stripe_status == 'active')
                            <span class="badge badge-success">{{$fullSubscription->stripe_status}}</span>
                        @else
                            <span class="badge badge-info">{{$fullSubscription->stripe_status}}</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>Stripe Price Id</td>
                    <td>{{$fullSubscription->stripe_price}}</td>
                </tr>
                <tr>
                    <td>Stripe Price</td>
                    <td>{{$activeSubscription['display_price']}}</td>
                </tr>
                <tr>
                    <td>Quantity</td>
                    <td>{{$fullSubscription->quantity}}</td>
                </tr>
                <tr>
                    <td>Created at</td>
                    <td>{{$fullSubscription->created_at}}</td>
                </tr>
                <tr>
                    <td>Trial ends at</td>
                    <td>{{$fullSubscription->trial_ends_at}}</td>
                </tr>
                <tr>
                    <td>Ends at</td>
                    <td>{{$fullSubscription->ends_at}}</td>
                </tr>
            @endif

        </table>

        @php
            } else {
                echo '<span class="text-danger">Not yet</span>';
            }
        @endphp
    </div>

    <div class="col-md-12 mt-4">
        <label class="main-pages-title">User Subscription Orders</label>
        <table class="table table-condensed">
            <tr>
                <td>Order Transaction ID</td>
                <td>Order Status</td>
                <td>Order Amount</td>
                <td>Order Created</td>
            </tr>
        @foreach(\MicroweberPackages\Order\Models\Order::where('created_by', $user->id)->get() as $order)
           <tr>
                <td>{{$order->transaction_id}}</td>
               <td>
                   {{$order->amount}} {{$order->currency}}
               </td>
                <td>
                    @if($order->is_paid == 1)
                        <span class="badge badge-success">Paid</span>
                    @else
                        <span class="badge badge-danger">Unpaid</span>
                    @endif
                </td>
                <td>{{$order->created_at}}</td>
           </tr>
        @endforeach
        </table>
    </div>

        <div class="col-md-12 mt-4">
            <label class="main-pages-title">User Sent Email</label>
            <table class="table table-bordered">
                <tr>
                    <td>#</td>
                    <td>Type</td>
                    <td>Created at</td>
                    <td>Email</td>
                </tr>
                @foreach(\MicroweberPackages\Notification\Models\NotificationMailLog::where('notifiable_id', $user->id)->get() as $email)
                    <tr>
                        <td>{{$email->id}}</td>
                        <td>{{$email->type}}</td>
                        <td>{{$email->created_at}}</td>
                        <td>
                           @if(!empty($email->html))
                                <a href="javascript:;"
                                   class="btn btn-outline-info btn-sm"
                                   onclick="previewEmailHtml('{{route('admin.panel.user-email-preview', $email->id)}}')">
                                    Preview
                                </a>
                            @else
                               ...
                           @endif
                        </td>
                    </tr>
                @endforeach
            </table>
            <script>
                function previewEmailHtml(emailUrl) {
                    mw.dialogIframe({
                        title: 'Email Preview',
                        id: 'mw-email-html-preview-dialog',
                        url: emailUrl,
                        width: 800,
                        height: 600,
                        autoHeight: true,
                    });
                }
            </script>
        </div>

    </div>

</div>
@endif
