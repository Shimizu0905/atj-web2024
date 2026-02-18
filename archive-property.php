<?php get_header(); ?>


<!-- pagecontent -->
<section class="pagecontent">

<div class="content post_container">


<!--archive_title-->
<div class="archive_title">

<!--title-->
<h3>
物件情報
</h3>
<!--//title-->

</div>
<!--//archive_title-->


<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>




<!-- posttxt -->
<div class="posttxt">
<?php get_template_part('inc/property-single'); ?>
</div>
<!-- //posttxt -->

	<?php 	endwhile;
	else : ?>
	<h3 class="mar_b_60 pad_b_10">記事はありません</h3>
	<p>お探しの記事は見つかりませんでした。</p>

	<?php endif; ?>

</section>
<!-- //pagecontent -->



<?php get_footer(); ?>
