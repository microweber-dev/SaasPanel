@extends('admin::layouts.app')

@section('content')

<script>
    window.addEventListener('mw_success', event => {
        mw.notification.success(event.detail.message);
    });
    window.addEventListener('mw_error', event => {
        mw.notification.error(event.detail.message);
    });
</script>

<div class="px-3">
<div class="row">

    @if(isset($cardStats) && !empty($cardStats))
    <div class="col-md-12">
        <div style="
              display: flex;
              overflow-x: scroll;
              gap: 10px;
            ">
            @foreach($cardStats as $cardStat)
                <div class="col-md-3 mb-2 card card-sm">
                    @if (isset($cardStat['link']))
                        <a href="{{$cardStat['link']}}">
                    @endif
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-auto">
                            <span class="{{$cardStat['bgClass']}} {{$cardStat['textClass']}} avatar">
                                <i class="{{$cardStat['icon']}}"></i>
                            </span>
                            </div>
                            <div class="col">
                                <div class="font-weight-medium">
                                    <strong>
                                        {{$cardStat['value']}}
                                    </strong>
                                </div>
                                <div class="text-secondary">
                                    {{$cardStat['name']}}
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (isset($cardStat['link']))
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="col-md-12">

        <div class="card style-1 mb-3 mt-3">
            <div class="card-body pt-3">

                <ul class="nav nav-tabs">

                    <li class="nav-item">
                        <a href="{{route('admin.panel.index')}}" class="nav-link
                              @if(route_is('admin.panel.index')) active @endif ">
                            Customers & Websites
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admin.panel.prepared-server-accounts')}}" class="nav-link
                              @if(route_is('admin.panel.prepared-server-accounts')) active @endif ">
                            Prepared Accounts
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admin.panel.templates')}}" class="nav-link
                         @if(route_is('admin.panel.templates')) active @endif ">
                            Templates
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admin.panel.servers')}}" class="nav-link
                         @if(route_is('admin.panel.servers')) active @endif ">
                           Servers
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admin.panel.settings')}}" class="nav-link
                         @if(route_is('admin.panel.settings')) active @endif ">
                            Settings
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admin.panel.system-emails')}}" class="nav-link
                         @if(route_is('admin.panel.system-emails')) active @endif ">
                            System Emails
                        </a>
                    </li>

                </ul>
                <div class="mt-2">

                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content2')

                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
