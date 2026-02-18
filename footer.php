

<!-- footer -->
<footer>
<div class="content footer_title">

<h1><a href="<?php echo home_url('/'); ?>">webあきたタウン情報<img src="<?php echo get_template_directory_uri(); ?>/images/logo.svg?20240329" /></a></h1>

<p>webあきたタウン情報は「秋田の楽しいコト、見つけよう！」をコンセプトに、グルメ、レジャー、エンタメなどの情報を毎月発信しているライフスタイルマガジンです。秋田の楽しい情報をさまざまな切り口で紹介しています。</p>

</div>

<!-- nav -->
<nav>

<div class="content footer_cat">
<!-- caticon -->
<?php get_template_part('inc/caticonlist'); ?>
<!-- caticon -->
</div>


<div class="content">
<!-- subnavi -->
<?php get_template_part('inc/subnavi'); ?>
<!-- subnavi -->
</div>

</nav>
<!-- //nav -->


<p class="content copyright">Copyright &copy; 株式会社あきたタウン情報 All Rights Reserved.</p>



</footer>
<!-- //footer -->

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/lozad/dist/lozad.min.js"></script>
<!--<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/js/scripts.js?<?php echo date("YmdHis"); ?>"></script>


<?php wp_footer(); ?>
</body>
</html>
