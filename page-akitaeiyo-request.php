<?php get_header(); ?>

<section class="pagecontent">

<div class="content post_container">

<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<?php remove_filter ('the_content', 'wpautop'); ?>

<!-- title -->
<h3 class="mar_b_40 txt_center"><?php the_title(); ?></h3>
<!-- //title -->

<div class=" mar_auto">
<?php echo do_shortcode('[mwform_formkey key="62170"]'); ?>
</div>

	<?php 	endwhile;
	else : ?>
<?php endif; ?>

</div>

</section>


<?php get_footer(); ?>
