<?php get_header(); ?>

<section class="pagecontent">


<div class="content post_container">
<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>

<?php remove_filter ('the_content', 'wpautop'); ?>


<!-- title -->
<h3 class="mar_b_40 txt_center">あきたdeシニアライフ<br /> 読者プレゼント応募フォーム</h3>
<!-- //title -->

<div class="mar_auto">
<p class="txt_red txt_center">2024年11月20日でお申し込みを締め切りました。<br>ご応募ありがとうございました。</p>
<?//php echo do_shortcode('[mwform_formkey key="80090"]'); ?>
</div>

<?php 	endwhile;
	else : ?>
<?php endif; ?>

</div>

</section>


<?php get_footer(); ?>
