<?php get_header(); ?>

<section id="" class="pagecontent">

	<div class="content post_container">

		<?php
		if (have_posts()) : // WordPress ループ
			while (have_posts()) : the_post(); // 繰り返し処理開始 
		?>


				<?php remove_filter('the_content', 'wpautop'); ?>

				<!-- title -->
				<h3 class="mar_b_40 txt_center">家族みんなの暮らしガイドブック読者プレゼント応募フォーム</h3>
				<!-- //title -->

				<div class=" mar_auto">
					<?php echo do_shortcode('[mwform_formkey key="98478"]'); ?>
				</div>

			<?php endwhile;
		else : ?>
		<?php endif; ?>


	</div>
</section>


<?php get_footer(); ?>