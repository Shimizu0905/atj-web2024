<!DOCTYPE HTML>
<html lang="ja">
<head>
<title><?php bloginfo('name') ; ?></title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="format-detection" content="telephone=no">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
<?php if(is_404()){ ?><meta http-equiv="refresh" content="2; URL=<?php echo home_url('/'); ?>"><?php } ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/yakuhanjp@4.0.1/dist/css/yakuhanjp.css">
<link href="<?php echo get_template_directory_uri(); ?>/css/style.css?<?php echo date("YmdHis"); ?>" rel="stylesheet">
<?php wp_head(); ?>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-SKVJL3P4PQ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-SKVJL3P4PQ');
</script>
</head>

<body id="ptop" oncontextmenu="return false;">

<!-- ローディング画面 -->
<div id="loader_wrap">
<div class="loader"></div>
</div>
<!-- //ローディング画面 -->

<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = 'https://connect.facebook.net/ja_JP/sdk.js#xfbml=1&version=v3.2&appId=102075130534759&autoLogAppEvents=1';
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

<!-- HEADER -->
<header>
<div class="header_content content">

<h1 class="head_logo"><a href="<?php echo home_url('/'); ?>"><img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg?20240329" alt="<?php bloginfo('name') ; ?>"/></a></h1>

<!-- header_right -->
<div class="header_right">

<!-- search_content -->
<div class="search" id="search"></div>
<div class="search_content" id="search_content">
<?php get_template_part('inc/searchform'); ?>
</div>
<!-- //search_content -->

<!-- navi -->
<div class="toggle" id="toggle">
  <div>
    <span></span>
    <span></span>
    <span></span>
  </div>
</div>
<!-- nav -->

<nav id="navi_container">

<div class="content">

<!-- catnavi -->
<?php get_template_part('inc/catnavi'); ?>
<!-- //catnavi -->

<!-- subnavi -->
<?php get_template_part('inc/subnavi'); ?>
<!-- //subnavi -->

</div>
</nav>
<!-- //nav -->

<!-- navi -->

</div>
<!-- //header_right -->

</div>
<!-- //header_content -->

<!-- caticon -->
<section class="top_caticon">
<div class="content swiper caticonswiper">
<?php get_template_part('inc/caticonlist'); ?>
</div>
</section>
<!-- caticon -->


</header>
<!-- //HEADER -->
