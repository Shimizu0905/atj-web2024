<?php get_header(); ?>

<section class="pagecontent">

<div class="content post_container">

<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<?php remove_filter ('the_content', 'wpautop'); ?>


<div class="mar_t_40 mar_auto">
<?php echo do_shortcode('[mwform_formkey key="66856"]'); ?>
<?php echo do_shortcode('[mwform_formkey key="69814"]'); ?>
</div>
	<?php 	endwhile;
	else : ?>
<?php endif; ?>

</div>
</section>


<?php get_footer(); ?>
