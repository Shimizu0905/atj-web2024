<?php get_header(); ?>

<!-- pagecontent -->
<section class="pagecontent">



<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<!-- top_magazine -->



<section id="top_magazine" class="top_magazine bg_blue fadein">

<div class="content top_tag_content">

<!-- maintitle -->
<h2 class="hide_pc">MAGAZINE<span>雑誌 あきたタウン情報</span></h2>
<!-- //maintitle -->

<!-- the loop -->
 
<div class="top_mag_content">

<!-- top_mag_img_content -->
<div class="top_mag_img_content">
<!--画像-->
<?php
$magimgId=get_post_meta($post->ID, 'magazineimg', true);
$magimg=wp_get_attachment_image_src($magimgId, 'full');
?>
<div class="top_mag_img">
<img src="<?php echo $magimg[0]; ?>" alt="<?php the_title(); ?>" class="image"/>
<!--発売日--><!--
<?php if (get_post_meta($post->ID, 'magazinedate', true)) : ?><div><p><?php echo nl2br(get_post_meta($post->ID, 'magazinedate', true)); ?></p><span>発売</span></div><?php endif; ?>
--><!--//発売日-->
</div>
<!--//画像-->
</div>
<!-- //top_mag_img_content -->

<!-- top_mag_txt_content -->
<div class="top_mag_txt_content">

<!-- maintitle -->
<h2 class="hide_sp">MAGAZINE<span>雑誌 あきたタウン情報</span></h2>
<!-- //maintitle -->

<!--title-->
<h3><?php the_title(); ?></h3>
<!--//title-->
<!--発売日-->
<?php if (get_post_meta($post->ID, 'magazinedate', true)) : ?><p><?php echo nl2br(get_post_meta($post->ID, 'magazinedate', true)); ?>発売</p><?php endif; ?>
<!--//発売日-->
<!--magazinetxt-->
<?php if (get_post_meta($post->ID, 'magazinetxt', true)) : ?>
<p><?php echo nl2br(get_post_meta($post->ID, 'magazinetxt', true)); ?></p>
<?php endif; ?>
<!--//magazinetxt-->

<!--link-->
<?php if (get_post_meta($post->ID, 'magazinelink', true)) : ?>
<div class="btn mar_t_60">
<a href="<?php echo nl2br(get_post_meta($post->ID, 'magazinelink', true)); ?>" target="_blank">READ MORE</a>
</div>
<?php endif; ?>
<!--//link-->

</div>
<!-- //top_mag_txt_content -->


</div>
<!-- //top_mag_content -->



</div>
</section>


<!-- //top_magazine -->
	<?php 	endwhile;
	else : ?>
	<h3 class="mar_b_60 pad_b_10">記事はありません</h3>
	<p>お探しの記事は見つかりませんでした。</p>

	<?php endif; ?>


</section>
<!-- //pagecontent -->




<?php get_footer(); ?>
