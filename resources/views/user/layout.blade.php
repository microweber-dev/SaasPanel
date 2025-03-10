<!DOCTYPE html>
<html prefix="og: http://ogp.me/ns#" {!! lang_attributes() !!} >

<head>
    <title>{{get_option('website_title', 'website')}} - Projects</title>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link href="//fonts.cdnfonts.com/css/milliard" rel="stylesheet"/>
    <link href="//fonts.googleapis.com/css?family=Inter:200,300,400,500,600,700,800,900" rel="stylesheet" />

    <link type="text/css" rel="stylesheet" media="all"
          href="<?php print(mw()->template->get_admin_system_ui_css_url()); ?>"/>

    <link type="text/css" rel="stylesheet" media="all" href="{{  mw_includes_url()}}api/libs/jqueryui/jquery-ui.css"/>

    <link href="{{site_url('public-assets/panel/assets/bootstrap.min.css')}}" rel="stylesheet"   crossorigin="anonymous">



    <style>

        @media screen and (min-width: 1700px) {
            .container {
                max-width: 1620px !important;
            }
        }

        body #projects-logo {
            width: 41px;
             background-position: left top;
            background-size: cover;
        }
        #projects-logo {
            width: 190px;
            height: 35px;
            cursor: pointer;
            font-size: 0;
            float: left;
        }
        .mw-logo-svg {
            display: inline-block;
            background-repeat: no-repeat;
            background-color: transparent;
            background-position: center;
            background-size: contain;
            background-image: url("data:image/svg+xml,%3Csvg fill='rgb(12, 109, 252)' version='1.1' xmlns='http://www.w3.org/2000/svg' xmlns:xlink='http://www.w3.org/1999/xlink' x='0px' y='0px' viewBox='0 0 612 115.6' style='enable-background:new 0 0 612 115.6;' xml:space='preserve'%3E%3Cpath d='M115.1,88.1L115.1,88.1c-1,1.8-2.2,3.7-3.5,5.3l0,0c-2.7,3.1-5.9,5.3-10,6.5l-40,12.6 c-1.8,0.6-3.7,0.2-5.3-0.8c-1.6-1-2.7-2.7-2.7-4.5l-7.3-78.7l1.6,0.2l3.7,0.2l7.1,0.6c2.2,0.2,4.1,1.8,4.3,3.7l7.3,57.9l15.3-3.5 l-8.8-56.9l1.8,0.2l2.7,0.2l4.9,0.4c1.6,0.2,3.3,1.6,3.5,3.3l9,50l11.4-2.4l-10-49.8c-1.2-6.1-6.9-11.6-13.1-12.4l-53.7-7.5 c-1.8-0.2-3.7,0.4-5.1,1.6c-1.4,1.2-2,3.1-2,4.9l5.1,89.4l0.2,5.1l0.2,2C16.1,112,4.7,99.7,4.7,83.2L4.1,25.3 c0-7.1,2.7-12.9,7.3-17.1c4.1-3.9,9.6-6.5,15.9-7.5c5.1-0.8,10.6-0.8,16.1,0.2L85.1,9c11.8,2.2,22.2,12.9,24.9,24.5l7.5,34.3 C119.1,74.6,118.1,82,115.1,88.1z'/%3E%3Cpath id='XMLID_237_' class='st0' d='M163.6,24.7h17.3l4.5,41.4h0.2l22-41.4h17.5l-12,57.1h-11.8l10.4-45.5h-0.2l-24.3,45.5h-9.6 l-5.5-45.5H172l-8.6,45.5h-11.8L163.6,24.7z'/%3E%3Cpath id='XMLID_234_' class='st0' d='M232.2,40.4h11.4l-8.8,41.4h-11.4L232.2,40.4z M245,34h-11.4l2-9.4H247L245,34z'/%3E%3Cpath id='XMLID_232_' class='st0' d='M276.4,54.6c0-4.9-2.7-6.9-7.5-6.9c-8.6,0-11.6,10.4-11.6,17.5c0,4.9,2,9,7.8,9 c5.1,0,8-3.7,9.2-7.8h11.4c-3.5,10.4-10.6,16.3-21.4,16.3c-11.4,0-18.4-5.7-18.4-17.7c0-14.1,8.6-25.9,23.3-25.9 c10,0,18.4,4.5,18.6,15.5H276.4z'/%3E%3Cpath id='XMLID_230_' class='st0' d='M297.2,40.4H308l-1.6,7.3l0.2,0.2c2.7-5.7,8.2-8.8,14.3-8.8c1.2,0,2.2,0,3.5,0.2l-2.2,11 c-1.6-0.4-3.3-0.8-4.9-0.8c-8.8,0-11.8,6.5-13.3,13.7l-3.9,18.4h-11.4L297.2,40.4z'/%3E%3Cpath id='XMLID_227_' class='st0' d='M345.2,39.3c11.4,0,19.2,5.5,19.2,17.5c0,14.5-9,26.1-24.1,26.1c-11.4,0-19-5.9-19-17.7 C321.5,51,330.5,39.3,345.2,39.3z M340.9,74.2c8.6,0,12.2-10.4,12.2-17.3c0-5.5-2.4-9.2-8.4-9.2c-8.4,0-12,10.2-12,17.1 C332.7,69.9,335.6,74.2,340.9,74.2z'/%3E%3Cpath id='XMLID_225_' class='st0' d='M413.1,81.8h-11.8l-1.4-29.2l0,0l-12.9,29h-11.8l-4.5-41.4h11.6l1.6,29.2h0.2l12.6-29.2h11.4 l1.2,29h0.2l13.3-29h12L413.1,81.8z'/%3E%3Cpath id='XMLID_222_' class='st0' d='M444.9,63.8c0,1,0,1.8,0,2.4c0,4.9,3.1,8.2,9.2,8.2c4.5,0,6.7-3.1,8.6-5.7h11.4 c-3.7,9.2-9.6,14.3-21.4,14.3c-11,0-18.4-6.3-18.4-18.2c0-13.3,8.8-25.5,22.8-25.5c11.4,0,19.2,6.1,19.2,18.2 c0,2.2-0.2,4.5-0.6,6.5h-30.8L444.9,63.8L444.9,63.8z M465.1,56.7c0-4.3-1-8.8-7.8-8.8c-6.3,0-9.6,4.1-11.2,8.8H465.1z'/%3E%3Cpath id='XMLID_219_' class='st0' d='M490.2,24.7h11.4l-4.3,20.2h0.2c3.5-3.9,6.7-5.5,12.2-5.5c10.4,0,14.9,8,14.9,17.5 c0,12.9-7.3,25.9-21.4,25.9c-5.7,0-11-1.8-13.1-7.5H490l-1.4,6.5h-10.4L490.2,24.7z M492.9,65.7c0,5.1,3.1,8.8,8.2,8.8 c8.6,0,12.2-10.2,12.2-17.3c0-5.1-2.2-9.2-8.2-9.2C496.3,47.9,492.9,58.3,492.9,65.7z'/%3E%3Cpath id='XMLID_216_' class='st0' d='M539.8,63.8c0,1,0,1.8,0,2.4c0,4.9,3.1,8.2,9.2,8.2c4.5,0,6.7-3.1,8.6-5.7H569 c-3.7,9.2-9.6,14.3-21.4,14.3c-11,0-18.4-6.3-18.4-18.2c0-13.3,8.8-25.5,22.8-25.5c11.4,0,19.2,6.1,19.2,18.2 c0,2.2-0.2,4.5-0.6,6.5h-30.8L539.8,63.8L539.8,63.8z M560,56.7c0-4.3-1-8.8-7.8-8.8c-6.3,0-9.6,4.1-11.2,8.8H560z'/%3E%3Cpath id='XMLID_214_' class='st0' d='M581.6,40.4h10.8l-1.6,7.3l0.2,0.2c2.7-5.7,8.2-8.8,14.3-8.8c1.2,0,2.2,0,3.5,0.2l-2.2,11 c-1.6-0.4-3.3-0.8-4.9-0.8c-8.8,0-11.8,6.5-13.3,13.7l-3.9,18.4H573L581.6,40.4z'/%3E%3C/svg%3E");
        }


        .header-free-trial-line-2 {

            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0;
            width: 100%;
            background: #fca499;
            border-color: #fca499;
            border-radius: 0;
            color: #ffffff;
            padding: 1rem;
        }

        .header-free-trial-line-2 a {
            color: #ffffff;
            text-decoration: underline !important;
            margin-left: 10px;
            font-weight: bold;
        }

        .header-free-trial-line-2 .btn-close {
            opacity: 1;
            filter: invert(1);
        }

        .header-free-trial-line {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background: #0373f1;
            border-color: #0373f1;
            border-radius: 0;
            color: #ffffff;
            height: 60px;
            margin-bottom: 0;
        }

        .header-free-trial-line a {
            color: #ffffff;
            text-decoration: underline !important;
            margin-left: 10px;
        }

        @media (max-width: 992px) {
            .header-free-trial-line span, a {
                font-size: 12px;
                width: 100%;
            }
        }
        @media only screen and (min-width: 600px) {
            .js-modal-livewire-content {
                max-width: 900px !important;
            }
        }
    </style>


    {!! mw_header_scripts() !!}



    <link type="text/css" href="{{site_url('public-assets/panel/assets/loading.css')}}" rel="stylesheet"/>
    <link type="text/css" href="{{site_url('public-assets/panel/assets/styles.css')}}" rel="stylesheet"/>

    <script src="{{  mw_includes_url()}}api/libs/jqueryui/jquery-ui.js"></script>
    <script src="{{  modules_url()}}panel/dist/libs.js"></script>

    <script src="{{site_url('public-assets/panel/assets/bootstrap.bundle.min.js')}}"></script>


    <script>
        mw.require('icon_selector.js');
        mw.iconLoader()
            .addIconSet('fontAwesome')
            .addIconSet('materialDesignIcons')
    </script>


</head>

<body>





@php
    $user = auth()->user();
    $demoStatus = \MicroweberPackages\Modules\Panel\UserDemo::get($user->id);
    $activeSubscription = getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting');
@endphp


<div>
    @include('panel::user.topbar-message')
</div>



  <nav class="navbar navbar-expand-md mw-process-header position-relative">



      <div class="container pe-0">
          <div class="navbar-row">
              <div id="header-logo-process">

                     @php
                     $logo = get_option('logo', 'website');
                    @endphp

                    @if($logo)
                         <a href="<?php print site_url() ?>projects">
                                <img src="{{ $logo }}" alt="logo" height="34px" />
                         </a>
                    @else
                         <a href="<?php print site_url() ?>projects" id="projects-logo" class="mw-logo-svg">{{get_option('brand_name', 'panel')}}.com</a>
                    @endif
              </div>


              <div class="mw-process-menu">
                  <div class="main-navigation-block">
                      <ul>
                          <li>
                              <a href="{{  site_url('projects')}}" class="text-white @if(request()->getUri() == site_url('projects')): ?> active @endif">Websites</a>
                          </li>

                          <li>
                              <a href="{{  site_url('projects/templates')}}" class="text-white @if(strpos(request()->getUri(), 'projects/templates') !== false): ?> active @endif">Templates</a>
                          </li>

                          <li>
                              <a href="{{  site_url('projects/plans')}}" class="text-white @if(strpos(request()->getUri(), 'projects/plans') !== false): ?> active @endif">Plan & Billing</a>
                          </li>

                          @if(is_module_installed('license-server'))
                              <li>
                                  <a href="{{  site_url('projects/licenses')}}" class="text-white @if(strpos(request()->getUri(), 'projects/licenses') !== false): ?> active @endif">Licenses</a>
                              </li>
                          @endif

                          <li>
                              <a href="{{  site_url('projects/profile')}}" class="text-white @if(strpos(request()->getUri(), 'projects/profile') !== false): ?> active @endif">Profile</a>
                          </li>

                          @php
                            $supportUrl = get_option('support_url', 'panel');
                          @endphp

                          @if ($supportUrl)
                            <li><a target="_blank" class="dropdown-item" href="{{$supportUrl}}">Support</a></li>
                          @else
                            <li><a target="_blank" class="dropdown-item" href="https://members.microweber.com/submitticket.php">Support</a></li>
                          @endif
                      </ul>
                  </div>
              </div>

              <div class="mw-process-right-menu-btn">
                  <div class="btn-group" role="group" id="header-profile-menu">
                      <button type="button">
                          @if(user_id())
                              <span>{{get_username_short()}}</span>
                          @endif
                      </button>
                      <ul>
                          <li><a class="dropdown-item" href="{{route('user.websites.profile')}}">My Profile</a></li>
                          <li><a class="dropdown-item" href="{{route('billing.portal')}}">Billing</a></li>
                          <li><a class="dropdown-item" href="{{route('billing.portal')}}">Invoices</a></li>
                          <li><a class="dropdown-item" href="{{route('user.websites.affiliate')}}">Affiliate Program</a></li>

                          @php
                          $supportUrl = get_option('support_url', 'panel');
                            @endphp
                          @if ($supportUrl)
                            <li><a target="_blank" class="dropdown-item" href="{{$supportUrl}}">Support</a></li>
                            @else
                          <li><a target="_blank" class="dropdown-item" href="https://members.microweber.com/submitticket.php">Support</a></li>
                            @endif

                          {{--<li><a class="dropdown-item" href="{{route('user.websites.profile')}}">Settings</a></li>--}}
                          <li><a class="dropdown-item" href="#" onclick='Livewire.emit("openModal", "panel::user-logout")' >Logout</a></li>
                      </ul>
                  </div>
                  <span class="mobile-menu-button">
                      <span></span>
                      <span></span>
                      <span></span>
                  </span>
              </div>
          </div>
      </div>
  </nav>

@if(isset($demoStatus) && $demoStatus['expired'] && !$activeSubscription)
    <div class="d-flex header-free-trial-line text-center alert alert-warning  alert-dismissible fade show" role="alert">
        <span> Your trial period is over! Purchase your business plan now.</span>
        <a href="<?php print site_url() ?>projects/plans" class="text-white ms-3">Purchase</a>
    </div>
@endif

  <div>
      @yield('content')
  </div>


  <div class="mw-process-footer">

      <div class="container">
          <div class="row position-relative">

                @include('panel::user.livewire.parts.footer-social-links')

                @include('panel::user.livewire.parts.footer-links')

                @include('panel::user.livewire.parts.footer-bottom')

          </div>

      </div>
  </div>

  <script>

      var profileMenu =  document.querySelector('#header-profile-menu')
      profileMenu.querySelector('button').addEventListener('click', function (){
          profileMenu.classList.toggle('active');
      });
      document.addEventListener('click', function (e){
          if(profileMenu.classList.contains('active') && !profileMenu.contains(e.target)) {
              profileMenu.classList.remove('active')
          }
      });

       document.querySelector('.mobile-menu-button').addEventListener('click', function (){
              this.classList.toggle('active')
              document.querySelector('.main-navigation-block').classList.toggle('active')

      })

      document.addEventListener('livewire:load', function () {
          Livewire.on("openModal", function (e, c){
              setTimeout(function () {
                  var input = document.querySelector('.modal.show input[type="text"]');
                  if(input) {
                      setTimeout(function () {
                          input.focus();
                      }, 300)
                  }
              }, 500)
          })
      })

  </script>

{!! mw_footer_scripts() !!}


<?php

$trackGtmLogin = \Session::get('LoginUserTrackGTM');
$trackGtmRegister = \Session::get('RegisteredUserTrackGTM');
if($trackGtmLogin){
  //  \Session::forget('LoginUserTrackGTM')
}
if($trackGtmRegister){
   // \Session::forget('RegisteredUserTrackGTM')
}
 ?>

<?php if($trackGtmRegister): ?>
<script>
    setTimeout(() => {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'conversion', {'send_to': 'AW-11084281555/fd5XCP6zpZoYENPtsqUp'});
        }
    }, 500);
</script>

<?php endif; ?>




<?php if(is_logged()): ?>
<script>
    setTimeout(() => {
        if (typeof gtag !== 'undefined') {
            gtag('set', {'user_id': '<?php print user_id(); ?>'}); // Set the user ID using signed-in user_id.
        }
    }, 500);
</script>
<?php endif; ?>





</body>
</html>
