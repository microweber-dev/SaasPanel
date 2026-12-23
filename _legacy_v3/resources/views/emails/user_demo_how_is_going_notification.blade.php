<?php
/*
subject: Creating a website with {{get_option('brand_name', 'panel')}}
*/
?>

<p>
    Hey, {{ $notifiable->first_name }}
</p>

<p>
    How creating website using {{get_option('brand_name', 'panel')}} going?
    Do you need any help?
</p>

<p>
    Just want to remind you that you are still in a Free Trail Period, but don’t worry
    you have 10 days before your website expire.
</p>

<p>
    <a href=<?php print site_url() ?>projects/plans">Upgrade now</a>
</p>

<p>
    Let us know if we can be helpful with anything.
</p>
