<div>

    <div class="mw-saas-my-profile">

        <div class="container">
            <div class="row">
                <div class="affiliate-box">

                    <div style="margin:70px 0px">
                        <h3 class="profile-title text-center" style="margin:0px">
                            {{get_option('brand_name', 'panel')}}
                            <span style="font-weight: 500;">
                                Affiliate Program
                            </span> 
                        </h3>
                        <p class="text-center">
                            Tell your friends about {{get_option('brand_name', 'panel')}} and earn 20% of their payments for 1 year.
                        </p>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div>
                                <label class="control-label">
                                    Your affiliate link
                                </label>
                                <input type="text" class="form-control" value="{{ $affiliateLink}}" />
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 my-4">
                        <div class="card w-full">
                            <div class="card-body">
                                <div>
                                    Affiliated users today
                                </div>
                                <div class="mt-2">
                                    {{ $affiliateLogTodayCount }}
                                </div>
                            </div>
                        </div>
                        <div class="card w-full">
                            <div class="card-body">
                                <div>
                                    Affiliated users total
                                </div>
                                <div class="mt-2">
                                    {{ $affiliateLogCount }}
                                </div>
                            </div>
                        </div>

                        <div class="card w-full">
                            <div class="card-body">
                                <div>
                                    Affiliated users websites
                                </div>
                                <div class="mt-2">
                                    {{ $affiliatedUsersWebsitesCount }}
                                </div>
                            </div>
                        </div>

                        <div class="card w-full">
                            <div class="card-body">
                                <div>
                                    Affiliated paid users
                                </div>
                                <div class="mt-2">
                                    {{ $affiliatedPaidUsersCount }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-body">
                            <div>
                                Your affiliated users
                            </div>
                            <div class="mt-2">
                                @if($affiliateLog->count() > 0)
                                    <table class="table table-hover">
                                        <thead>
                                        <tr>
                                            <th scope="col">User</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($affiliateLog as $log)
                                            <tr>
                                                <td>
                                                    {{$log->userMaskedEmail}}
                                                </td>
                                                <td>
                                                    {{ $log->created_at }}
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>

                                @else
                                    <div class="alert alert-info">
                                        No users for now.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="text-center" style="margin-top:50px; margin-bottom:90px;">
                        <div>
                            <h3>
                                You can earn your income when you write to us at:
                            </h3>
                            <b>
                                <a style="font-size:19px" href="mailto:{{get_option('support_email', 'panel')}}">{{get_option('support_email', 'panel')}}</a>
                            </b>
                        </div>
                        <div class="mt-2">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
