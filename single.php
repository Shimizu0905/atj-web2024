<?php get_header(); ?>

<!-- INFORMATION -->
<section class="pagecontent">

<div class="content post_container">

<?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>



<!-- title -->
<div class="articlelist single_title">

<div class="cattag">
<?php get_template_part('inc/cattag-single'); ?>
</div>

<h3 class="mar_b_10"><?php the_title(); ?></h3>


<div class="single_date">
<span class="date"><?php the_time('Y.m.d'); ?><?php if(get_the_time('Y/m/d') < get_the_modified_date('Y/m/d')):?>
  <br class="brsp" />（更新日:<?php the_modified_date('Y.m.d') ?>）
<?php endif;?></span>
<!-- share -->
<?php get_template_part('inc/share'); ?>
<!-- //share -->
</div>

<!--writer-->
<?php get_template_part('inc/writer'); ?>
<!--//writer-->

</div>
<!-- //title -->



<!-- posttxt -->
<div class="posttxt">

<?php the_content(); ?>





<?php 
  wp_link_pages( array(
    'before'    => '<div class="pager">',
    'after'     => '</div>',
  ) ); 
?>



<?php if (get_post_meta($post->ID, '動画', true)) : ?>
<!-- 動画 -->
<div class="video mar_b_20">
<?php echo get_post_meta($post->ID, '動画', true); ?>
</div>
<!-- //動画 -->
<?php endif; ?>



<?php if (get_post_meta($post->ID, 'detail-title', true)) : ?>
<!-- 基本情報 -->
<div class="postdetail">

<h4><?php echo nl2br(get_post_meta($post->ID, 'detail-title', true)); ?></h4>



<?php if (get_post_meta($post->ID, '画像', true)) : ?>
<!--画像-->
<div class="swiper singleswiper">
<ul class="swiper-wrapper">
<?php $comments = SCF::get( '画像ギャラリー' ); foreach ( $comments as $field_name => $field_value ) { 	?>
	<li class="swiper-slide"><?php echo wp_get_attachment_image( $field_value['画像'],'large'); ?></li>
<?php } ?>
</ul>
<div class="swiper-button-next"></div>
<div class="swiper-button-prev"></div>
</div>
<!--//画像-->
<!--サムネイル-->
<div class="swiper-container singlethumbswiper">
<ul class="swiper-wrapper">
<?php $comments = SCF::get( '画像ギャラリー' ); foreach ( $comments as $field_name => $field_value ) { 	?>
	<li class="swiper-slide"><?php echo wp_get_attachment_image( $field_value['画像'],'large'); ?></li>
<?php } ?>
</ul>
</div>
<!--//サムネイル-->
<?php endif; ?>



<table class="postdetail_tb">

<?php if (get_post_meta($post->ID, '開催日', true)) : ?>
<tr><th>開催日</th><td><?php echo nl2br(get_post_meta($post->ID, '開催日', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '住所', true)) : ?>
<tr><th>住所</th><td><?php echo nl2br(get_post_meta($post->ID, '住所', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'tel', true)) : ?>
<tr><th>TEL</th><td><a href="tel:<?php echo get_post_meta($post->ID, 'tel', true); ?>" class="link_color"><?php echo get_post_meta($post->ID, 'tel', true); ?></a></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'fax', true)) : ?>
<tr><th>FAX</th><td><?php echo get_post_meta($post->ID, 'fax', true); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '営業時間', true)) : ?>
<tr><th>営業時間</th><td><?php echo nl2br(get_post_meta($post->ID, '営業時間', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '定休日', true)) : ?>
<tr><th>定休日</th><td><?php echo nl2br(get_post_meta($post->ID, '定休日', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '席数', true)) : ?>
<tr><th>席数</th><td><?php echo nl2br(get_post_meta($post->ID, '席数', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '駐車場', true)) : ?>
<tr><th>駐車場</th><td><?php echo nl2br(get_post_meta($post->ID, '駐車場', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '入場料', true)) : ?>
<tr><th>料金</th><td><?php echo nl2br(get_post_meta($post->ID, '入場料', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '開催場所', true)) : ?>
<tr><th>開催場所</th><td><?php echo nl2br(get_post_meta($post->ID, '開催場所', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'wifi', true)) : ?>
<tr><th>Wi-Fi</th><td><?php echo nl2br(get_post_meta($post->ID, 'wifi', true)); ?></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'お問い合わせ担当者', true) || get_post_meta($post->ID, 'お問い合わせ電話番号', true)) : ?>
<tr><th>お問い合わせ</th><td>
<?php if (get_post_meta($post->ID, 'お問い合わせ担当者', true)) : ?><?php echo nl2br(get_post_meta($post->ID, 'お問い合わせ担当者', true)); ?><br><?php endif; ?>
<a href="tel:<?php echo get_post_meta($post->ID, 'お問い合わせ電話番号', true); ?>" class="link_color"><?php echo get_post_meta($post->ID, 'お問い合わせ電話番号', true); ?></a></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'hp', true)) : ?>
<tr><th>HP</th><td><a href="<?php echo get_post_meta($post->ID, 'hp', true); ?>" class="link_color" target="_blank"><?php echo get_post_meta($post->ID, 'hp', true); ?></a></td></tr>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'リスト見出し', true)) : ?>
<?php
		$group_set = SCF::get( 'その他リスト' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<tr><th><?php echo esc_html( $field_value['リスト見出し'] ); ?></th><td><?php echo nl2br($field_value['リスト内容']) ; ?></td></tr>
<?php } ?>
<?php endif; ?>
</table>

<?php if (get_post_meta($post->ID, 'googlemap', true)) : ?>
<div class="map_content mar_t_40">
<?php echo nl2br(get_post_meta($post->ID, 'googlemap', true)); ?>
</div>
<?php endif; ?>

</div>
<!-- //基本情報 -->
<?php endif; ?>


</div>
<!-- //posttxt -->
<!-- share -->
<?php get_template_part('inc/share-foot'); ?>
<!-- //share -->

<!-- tags_content -->
<div class="tags_content">
<?php get_template_part('inc/cattag-single'); ?>
</div>
<!-- //tags_content -->


</div>
<!-- //content post_container -->

</section>
<!-- //INFORMATION -->


<!-- recommended -->
<section id="recommended" class="bg_blue recommended">

<div class="content">
<h2>RECOMMEND<span>関連記事</span></h2>

<?php
$cats = get_the_category();
// 現在のページカテゴリIDを取得
$category = array();
foreach ($cats as $cat) {
  $category[] = $cat->cat_ID;
}
$args = array(
  'post_type' => 'post', //投稿タイプ
  'posts_per_page' => '10', //表示する記事数
  'post__not_in' => array($post->ID), //現在記事は含めない
  'category__in' => $category, //現在のページカテゴリID
  'orderby' => 'rand', //ランダム取得
  'date_query' => array(
	array(
		'before'    => 'today',
	),
    array(
        'after' => '6 month ago'
	),
	'inclusive' => true,
)
);
$the_query = new WP_Query($args);
?>
<ul class="articlelist newlist">
<?php if ($the_query->have_posts()) : ?>
  <?php while ($the_query->have_posts()) : $the_query->the_post();
  ?>
<?php get_template_part('inc/articlelist'); ?>
  <?php endwhile; ?>
</ul>
<?php else : ?>
  <p>まだデータがありません。</p>
<?php endif; ?>

</div>

</section>
<!-- //recommended -->


	<?php 	endwhile;
	else : ?>
	<h3 class="mar_b_60 pad_b_10">記事はありません</h3>
	<p>お探しの記事は見つかりませんでした。</p>

	<?php endif; ?>


<!-- top_ranking -->
<section id="top_ranking" class="top_ranking fadein">
<?php get_template_part('inc/ranklist'); ?>
</section>
<!-- //top_ranking -->

<!-- top_new -->
<section id="top_new" class="new fadein">
<?php get_template_part('inc/newlist'); ?>
</section>
<!-- //top_new -->



<?php get_footer(); ?>
