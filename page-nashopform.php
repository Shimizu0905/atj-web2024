<?php get_header(); ?>

<section id="" class="pagecontent">

<div class="content post_container">

<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<?php remove_filter ('the_content', 'wpautop'); ?>

<!-- title -->
<h3 class="mar_b_40 txt_center">N/A取り扱い店舗募集中！応募フォーム</h3>
<!-- //title -->

<div class=" mar_auto">
<?php echo do_shortcode('[mwform_formkey key="57404"]'); ?>
</div>

	<?php 	endwhile;
	else : ?>
<?php endif; ?>


</div>
</section>


<?php get_footer(); ?>
