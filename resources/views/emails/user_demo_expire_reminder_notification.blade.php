<?php
/*
subject: Your trial period will expire soon
*/
?>

<p>
    Hey, {{ first_name }}
</p>

<p>
    Are you ready with your website?
</p>

<p>
    Just want to remind you that your are on a free-trail period which will expire in 7 days.
    You need to upgrade to continue using the {{get_option('brand_name', 'panel')}} platform.
</p>

<p>
    You can upgrade now for just $1 dollar for the first month. This way
    you will have a change to finish your website if you don’t have time now.
</p>

<p>
    <a href=<?php print site_url() ?>projects/plans">Upgrade now</a>
</p>

<p>
    Have a great day!
</p>
