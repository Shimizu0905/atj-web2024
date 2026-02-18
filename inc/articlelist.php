
<!-- list -->
<li class="swiper-slide">


<!--thumb_content-->
<div class="thumb_content mar_b_10">
<a href="<?php the_permalink(); ?>">
<!--thumb-->
<div class="thumb_img">
<?php if(has_post_thumbnail()) { ?>
<?php the_post_thumbnail('thumbnail', array(
                        'class'	=> 'image mar_b_20',
                        'loading'	=> 'lazy',
                        'alt'	=> trim(strip_tags( $post->post_title )),
                        'title'	=> trim(strip_tags( $post->post_title )),
)); ?>
<?php } else { //画像が無い場合はデフォルトのサムネイルを表示 ?>
<img src="<?php echo get_template_directory_uri(); ?>/images/thumb.png" alt="<?php the_title(); ?>" class="image mar_b_20" loading="lazy" />
<?php } ?>
</div>
<!--//thumb-->

<!--PR-->
<?php $fields = SCF::get('prsetting'); ?>
<?php if($fields): ?>
  <!-- 入力がある場合 -->
  <?php foreach($fields as $field): ?>
  <span class="badge_pr">PR</span>
  <?php endforeach; ?>
<?php endif; ?>
<!--//PR-->

<!--NEW-->
<?php
  $days = 7;  // NEWを付ける最新記事の期間(日数)
  $today = date_i18n('U');  // 現在の時間
  $entry = get_the_time('U');  // 投稿日の時間
  $term = date('U',($today - $entry)) / 86400;
  if( $days > $term ){
    echo '<span class="badge_new">NEW</span>';
  }
?>
<!--//NEW-->
</a>
</div>
<!--//thumb_content-->

<!--title-->
<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
<!--//title-->

<!--date-->
<p class="date">
<?php the_time('Y.m.d'); ?>
</p>
<!--//date-->

<?php if('events' ===get_post_type()): ?>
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

<?php else: ?>
<!--cat-->
<div class="cattag">
<?php get_template_part('inc/cattag'); ?>
</div>
<!--//cat-->
<?php endif; ?>






</li>
<!-- //list -->