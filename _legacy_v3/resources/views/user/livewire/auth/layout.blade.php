<!DOCTYPE html>
<html prefix="og: http://ogp.me/ns#" <?php print lang_attributes(); ?>>

<head>

    <title>Auth</title>

    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>

    <?php get_favicon_tag(); ?>


    {{--  <meta property="og:title" content="{content_meta_title}"/>
      <meta name="keywords" content="{content_meta_keywords}"/>
      <meta name="description" content="{content_meta_description}"/>
      <meta property="og:type" content="{og_type}"/>
      <meta property="og:url" content="{content_url}"/>
      <meta property="og:image" content="{content_image}"/>
      <meta property="og:description" content="{og_description}"/>
      <meta property="og:site_name" content="{og_site_name}"/>--}}


    <link href="//fonts.cdnfonts.com/css/milliard" rel="stylesheet"/>
    <link href="//fonts.googleapis.com/css?family=Inter" rel="stylesheet"/>


    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <link href="//fonts.cdnfonts.com/css/milliard" rel="stylesheet"/>
    <link href="//fonts.googleapis.com/css?family=Inter:200,300,400,500,600,700,800,900" rel="stylesheet" />

    <link type="text/css" rel="stylesheet" media="all"
          href="<?php print(mw()->template->get_admin_system_ui_css_url()); ?>"/>

    <link type="text/css" rel="stylesheet" media="all" href="{{  mw_includes_url()}}api/libs/jqueryui/jquery-ui.css"/>

    <link href="{{site_url('public-assets/panel/assets/bootstrap.min.css')}}" rel="stylesheet"   crossorigin="anonymous">
    <link href="{{modules_url().'panel/dist/login.css'}}" rel="stylesheet"   crossorigin="anonymous">


    @livewireStyles

</head>
<body>

<script src="{{  mw()->template->get_apijs_settings_url()}}"></script>
<script src="{{  mw()->template->get_apijs_url()}}"></script>

<script src="{{  mw_includes_url()}}api/libs/jqueryui/jquery-ui.js"></script>


@livewireScripts

<script defer src="<?php print template_url() ?>assets/js/alpine.min.js"></script>

<script>
    mw.require('icon_selector.js');
    mw.iconLoader()
        .addIconSet('fontAwesome')
        .addIconSet('materialDesignIcons')
</script>

<div>
    @yield('content')
</div>

<script>
    mw.require('icon_selector.js');
    mw.lib.require('bootstrap5js');
    mw.lib.require('bxslider');
    mw.lib.require('slick');
    mw.iconLoader()
        .addIconSet('iconsMindLine')
        .addIconSet('iconsMindSolid')
        .addIconSet('fontAwesome')
        .addIconSet('materialDesignIcons')
</script>


@php
    $websiteFooterScripts = get_option('website_footer', 'website');
    if ($websiteFooterScripts != false and trim($websiteFooterScripts) != '') {
        print $websiteFooterScripts;
    }

      $templateFooterScripts = template_dir() . 'footer_scripts_common.php';
      if(is_file($templateFooterScripts)){
          include($templateFooterScripts);
      }


@endphp

</body>
</html>
