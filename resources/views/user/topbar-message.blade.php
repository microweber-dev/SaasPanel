<?php

if(!getUserActiveSubscriptionPlanBySKU(user_id(), 'hosting') AND !isset($_COOKIE['promoplans1']) AND isset($demoStatus) && !$demoStatus['expired']) { ?>
<div class="d-md-flex d-none header-free-trial-line-2 text-center alert alert-warning  alert-dismissible fade show" role="alert">

    Enjoy {{get_option('brand_name', 'panel')}} only for $1/month for the first month.
    <a class="ms-3"  href="{{site_url('projects/plans?subscribe_to_plan_id=22')}} ?>">Sign up now</a>

    <button type="button" onclick="mw.cookie.set('promoplans1', '1')" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php  } ?>
