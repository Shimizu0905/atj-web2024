<?php get_header(); ?>

<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>

<div class="pagecontent link_or">
	<?php remove_filter ('the_content', 'wpautop'); ?><?php the_content(); ?>
</div>

	<?php 	endwhile;
	else : ?>
	<h3>記事はありません</h3>
	<p>お探しの記事は見つかりませんでした。</p>

	<?php endif; ?>

<?php get_footer(); ?>
