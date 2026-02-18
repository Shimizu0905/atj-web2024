

<li>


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

</a>
</div>
<!--//thumb_content-->

<!--title-->
<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
<!--//title-->

<!--date-->
<?php if (get_post_meta($post->ID, '開催日時', true)) : ?>
<p class="date"><i class="ri-time-line"></i> <?php echo esc_html(get_post_meta($post->ID , '開催日時' ,true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '場所', true)) : ?>
<p class="place"><i class="ri-map-pin-line"></i> <?php echo esc_html(get_post_meta($post->ID , '場所' ,true)); ?></p>
<?php endif; ?>
<!--//date-->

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

</li>

