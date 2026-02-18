<?php get_header(); ?>

<!-- pagecontent -->
<section class="pagecontent">

<div class="content post_container">


<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<!-- title -->
<div class="articlelist single_title">


<!--cat-->
<div class="cattag">
<?php
$term = get_the_terms($post->ID,'events-cat');
if ( $term ) {
foreach ( $term as $terms ){
//テスト環境
if( $terms->slug=="kenpoku" || $terms->slug =="kenou" || $terms->slug =="kennan" ) { //表示したくないカテゴリのID
  echo '';
} else {
echo '<a href="'.get_term_link($terms).'">'.$terms ->name.'</a>';
}
}
}
?>
</div>
<!--//cat-->

<h3 class="mar_b_10"><?php the_title(); ?></h3>


<div class="single_date">
<span class="date"><?php the_time('Y.m.d'); ?><?php if(get_the_time('Y/m/d') < get_the_modified_date('Y/m/d')):?>
<br class="brsp" />（（更新日:<?php the_modified_date('Y.m.d') ?>）
<?php endif;?></span>
<!-- share -->
<?php get_template_part('inc/share'); ?>
<!-- //share -->
</div>


</div>
<!-- //title -->




<!-- posttxt -->
<div class="posttxt">

<?php the_content(); ?>




<!-- 基本情報 -->
<div class="postdetail mar_b_20">

<h4><?php echo nl2br(get_post_meta($post->ID, 'eventtitle', true)); ?></h4>

<table class="postdetail_tb">

<?php if (get_post_meta($post->ID, '開催日時', true)) : ?>
<tr><th>開催日時</th><td><?php echo nl2br(get_post_meta($post->ID, '開催日時', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '場所', true)) : ?>
<tr><th>住所</th><td><?php echo nl2br(get_post_meta($post->ID, '場所', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'イベント駐車場', true)) : ?>
<tr><th>駐車場</th><td><?php echo nl2br(get_post_meta($post->ID, 'イベント駐車場', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '料金', true)) : ?>
<tr><th>料金</th><td><?php echo nl2br(get_post_meta($post->ID, '料金', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'eventlink', true)) : ?>
<tr><th>HP</th><td><a href="<?php echo nl2br(get_post_meta($post->ID, 'eventlink', true)); ?>" target="_blank" class="link_color"><?php echo nl2br(get_post_meta($post->ID, 'eventlink', true)); ?></a></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '問い合わせ', true)) : ?>
<tr><th>お問い合わせ</th><td><?php echo nl2br(get_post_meta($post->ID, '問い合わせ', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'イベントTEL', true)) : ?>
<tr><th>電話番号</th><td><a href="tel:<?php echo get_post_meta($post->ID, 'イベントTEL', true); ?>" class="link_color"><?php echo get_post_meta($post->ID, 'イベントTEL', true); ?></a></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'イベントカスタム項目', true)) : ?>
<?php
		$group_set = SCF::get( 'scf-event-custom' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<tr><th><?php echo esc_html( $field_value['イベントカスタム項目'] ); ?></th><td><?php echo nl2br($field_value['イベントカスタム内容']) ; ?></td></tr>
<?php } ?>
<?php endif; ?>

</table>


<?php if (get_post_meta($post->ID, 'eventmap', true)) : ?>
<div class="map_content mar_t_40">
<?php echo nl2br(get_post_meta($post->ID, 'eventmap', true)); ?>
</div>
<?php endif; ?>

</div>
<!-- //基本情報 -->


</div>
<!-- //posttxt -->
<!-- share -->
<?php get_template_part('inc/share-foot'); ?>
<!-- //share -->



	<?php 	endwhile;
	else : ?>
	<h3 class="mar_b_60 pad_b_10">記事はありません</h3>
	<p>お探しの記事は見つかりませんでした。</p>

	<?php endif; ?>



</div>
<!-- //content -->

</section>
<!-- //pagecontent -->



<!-- eventtab -->
<section class="pagecontent bg2">
<div class="content">
<?php get_template_part('inc/event-tab'); ?>

<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>/events/">イベント情報トップ</a>
</div>
<!-- //btn -->
</div>
<!-- //content -->
</section>
<!-- //eventtab -->



<!-- top_ranking -->
<section id="top_ranking" class="top_ranking fadein">
<?php get_template_part('inc/ranklist'); ?>
</section>
<!-- //top_ranking -->

<!-- top_new -->
<section id="top_new" class="top_new  fadein">
<?php get_template_part('inc/newlist'); ?>
</section>
<!-- //top_new -->

<?php get_footer(); ?>
