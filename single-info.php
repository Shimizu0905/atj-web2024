<?php get_header(); ?>


<!-- INFORMATION -->
<section class="pagecontent">


<div class="content">
<!-- title -->
<h2>INFORMATION<span>お知らせ</span></h2>
<!-- //title -->


<div class="content post_container">

<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<!-- title -->
<div class="articlelist single_title">

<h3 class="mar_b_10"><?php the_title(); ?></h3>


<div class="single_date">
<span class="date"><?php the_time('Y.m.d'); ?></span>
<!-- share -->
<?php get_template_part('inc/share'); ?>
<!-- //share -->
</div>

</div>
<!-- //title -->


<!-- posttxt -->
<div class="posttxt news_content">

<?php the_content(); ?>

</div>
<!-- //posttxt -->

<?php 	endwhile;
	else : ?>
	<h3 class="mar_b_60 pad_b_10">記事はありません</h3>
	<p>お探しの記事は見つかりませんでした。</p>

	<?php endif; ?>

<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>/info/">お知らせ一覧</a>
</div>
<!-- //btn -->
</div>
<!-- // post_container -->




</div>
<!-- //content -->

</section>
<!-- //INFORMATION -->


<?php get_footer(); ?>
