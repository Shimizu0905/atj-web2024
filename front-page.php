<?php get_header(); ?>


<!-- mainimg -->
<div class="mainimg">
<div class="swiper main-swiper">
<!-- swiper-wrapper -->
<ul class="swiper-wrapper">
    <?php
    $args = array(
        'has_password' => false,
        'post_type' => 'slider',
        'post_status' => 'publish',
        'posts_per_page' => -1
      );
    ?>
<?php
    // the query
    $the_query = new WP_Query( $args ); ?>

<?php if ( $the_query->have_posts() ) : ?>
<!-- the loop -->
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
<?php
$imgId=get_post_meta($post->ID, 'slider_img', true);
$img=wp_get_attachment_image_src($imgId, 'sliderimg');
?>
<li class="swiper-slide">
<?php if (get_post_meta($post->ID, 'slidelink', true)) : ?><a href="<?php echo nl2br(get_post_meta($post->ID, 'slidelink', true)); ?>" target="<?php echo get_post_meta($post->ID, 'slidetarget', true); ?>"><?php endif; ?>
<img src="<?php echo $img[0]; ?>" alt="<?php the_title(); ?>"/>
<?php if (get_post_meta($post->ID, 'slidetxt', true)) : ?>
<p class="slider-caption <?php echo get_post_meta($post->ID, 'slidetxtposition', true); ?>"><span><?php echo nl2br(get_post_meta($post->ID, 'slidetxt', true)); ?></span></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'slidelink', true)) : ?></a><?php endif; ?>
</li>
<?php endwhile; ?>
<?php wp_reset_postdata(); ?>
<?php endif; ?>
</ul>
<!-- //swiper-wrapper -->


<div class="swiper-button-next"></div>
<div class="swiper-button-prev"></div>

<div class="swiper-pagination"></div>

</div>

</div>
<!-- //mainimg -->


<!-- top_news -->
<section id="top_news" class="top_news">

<div class="content top_news_content bg_gray">

<p class="top_news_ttl">お知らせ</p>

<?php
   $newslist = get_posts( array(
    'post_type' => 'info',
    'posts_per_page' => 1
  ));
    foreach( $newslist as $post ):
    setup_postdata( $post );
 ?>

<!--list-->
<span class="top_news_date"><?php the_time('Y.m.d'); ?></span><span class="news_link"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></span>
<!--//list-->

<?php
  endforeach;
  wp_reset_postdata();
?>
</div>

</section>
<!-- //top_news -->


<!-- top_pickup -->
<section id="top_pickup" class="top_pickup bg2">

<div class="content">

<!-- title -->
<h2>PICK UP<span>ピックアップ</span></h2>
<!-- //title -->

<?php
$args = array(
    'has_password' => false,
    'post_type' => array('events', 'post'),
    'post_status' => 'publish',
    'meta_key' => 'pickup', //カスタムフィールドのキー
    'meta_value' => 'pickup', //カスタムフィールドの値
    'orderby' => 'menu_order',
    'order' => 'ASC',
    'posts_per_page' => 8);
?>
<?php
// the query
$the_query = new WP_Query( $args ); ?>
 
<?php if ( $the_query->have_posts() ) : ?>
<ul class="articlelist pickuplist">
<!-- the loop -->
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
 
<?php get_template_part('inc/articlelist'); ?>
 
<?php endwhile; ?>
<!-- end of the loop -->
</ul>
<?php wp_reset_postdata(); ?>
<?php else : ?>
<p>ただいま準備中です。</p>
<?php endif; ?>

</div>

</section>
<!-- //top_pickup -->





<!-- top_new -->
<section id="top_new" class="top_new fadein">

<?php get_template_part('inc/newlist'); ?>

</section>
<!-- //top_new -->





<!-- top_feature -->
<section id="top_feature" class="top_feature bg_blue fadein">

<div class="content">

<!-- title_sp -->
<h2 class="hide_pc">SPECIAL FEATURE<span>特集</span></h2>
<!-- //title_sp -->

<div class="swiper featureswiper">
<?php
  $arg = array(
            'has_password' => false,
             'posts_per_page' => 5,
             'orderby' => 'date',
             'order' => 'DESC',
             'category_name' => 'post-feature' //post-feature
         );
  $posts = get_posts( $arg );
  if( $posts ): ?>

<!-- col2_content -->
<ul class="swiper-wrapper articlelist featurelist">
<?php
      foreach ( $posts as $post ) :
        setup_postdata( $post ); ?>


<!-- list -->
<li class="swiper-slide">


<div class="featurelist_content">

<div class="featurelist_txt">

<!-- title -->
<h2 class="hide_sp">SPECIAL FEATURE<span>特集</span></h2>
<!-- //title -->

<!--title-->
<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
<!--//title-->

<!--caption-->
<?php if (get_post_meta($post->ID, 'feature_caption', true)) : ?>
<p class="top_feature_caption"><a href="<?php the_permalink(); ?>"><?php echo nl2br(get_post_meta($post->ID, 'feature_caption', true)); ?></a></p>
<?php endif; ?>
<!--//caption-->

<!--date-->
<p class="date">
<?php if(get_the_time('Y/m/d') < get_the_modified_date('Y/m/d')):?>
<?php the_modified_date('Y.m.d') ?>
<?php else:?>
<?php the_time('Y.m.d'); ?>
<?php endif;?>
</p>
<!--//date-->

<!--cat-->
<div class="cattag">
<?php get_template_part('inc/cattag'); ?>
</div>
<!--//cat-->

</div>
<!--//featurelist_txt-->

<!--thumb_content-->
<div class="thumb_content mar_b_10">
<a href="<?php the_permalink(); ?>">
<!--thumb-->
<div class="thumb_img">
<?php if(has_post_thumbnail()) { ?>
<?php the_post_thumbnail('featurethumb', array(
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


</div><!--//featurelist_content-->



</li>
<!-- //list -->

<?php endforeach; ?>
</ul>
<!-- //col2_content -->

<?php
  endif;
  wp_reset_postdata();
?>
<div class="swiper-button-next"></div>
<div class="swiper-button-prev"></div>

<div class="swiper-pagination"></div>

</div>


<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>postcategory/post-feature/">READ MORE</a>
</div>
<!-- //btn -->

</div>
<!-- //content -->

</section>
<!-- //top_feature -->


<!-- top_events -->
<section id="top_events" class="top_events fadein">

<div class="content">

<!-- title -->
<div class="title_content">
<h2>EVENT<span>イベント情報</span></h2>
<!-- btn -->
<div class="btn_event">
<a href="<?php echo home_url('/'); ?>/event-form/"><span>イベント掲載希望はこちらから</span><p><i class="ri-arrow-right-circle-line"></i> 申し込みフォーム</p></a>
</div>
<!-- //btn -->

</div>
<!-- //title -->


<?php get_template_part('inc/event-tab'); ?>


<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>/events/">VIEW ALL</a>
</div>
<!-- //btn -->

</div>


</section>
<!-- //top_events -->



<!-- top_tag -->
<section id="top_tag" class="top_tag bg_blue fadein">

<div class="content top_tag_content">

<!-- title -->
<div class="title_content">
<h2>RECOMMEND TAG<span>注目タグ</span></h2>
</div>
<!-- //title -->

<?php
$args = array(
    'has_password' => false,
    'post_type' => 'tags',
    'post_status' => 'publish',
    'posts_per_page' => 1);
?>
<?php
// the query
$the_query = new WP_Query( $args ); ?>
 
<ul class="top_tag_list">
<?php if ( $the_query->have_posts() ) : ?>
<!-- the loop -->
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
 
<?php
  $scf_field = SCF::get('mytagcloud');
  foreach( $scf_field as $value ){
    $cat = get_category($value);
    $category_link = get_category_link($cat);
    echo '<li><a href="'.esc_url($category_link).'">#'.$cat->name.'</a></li>';
  }
?>
 
<?php endwhile; ?>

<?php wp_reset_postdata(); ?>
<?php else : ?>
<li>ただいま準備中です。</li>
<?php endif; ?>
</ul>




</div>

</section>
<!-- //top_tag -->


<!-- top_ranking -->
<section id="top_ranking" class="top_ranking fadein">

<?php get_template_part('inc/ranklist'); ?>


</section>
<!-- //top_ranking -->


<!-- top_gallery -->
<section id="top_gallery" class="top_gallery bg_gray fadein">

<div class="content">

<!-- title -->
<div class="title_content">
<h2><i class="ri-instagram-line insta_icon"></i>Instagram<span>インスタグラム</span></h2>
</div>
<!-- //title -->


<ul id="insta" class="instalist">
<?php get_template_part('inc/instagram'); ?>
</ul>

<!-- btn -->
<div class="btn mar_t_60">
<a href="https://www.instagram.com/akitatownjoho/" target="_blank">VIEW ON INSTAGRAM</a>
</div>
<!-- //btn -->
</div>

</section>
<!-- //top_gallery -->





<!-- top_magazine -->
<?php
$args = array(
    'has_password' => false,
    'post_type' => 'magazine',
    'post_status' => 'publish',
    'posts_per_page' => 1);
?>
<?php
// the query
$the_query = new WP_Query( $args ); ?>
 
<?php if ( $the_query->have_posts() ) : ?>


<section id="top_magazine" class="top_magazine bg_blue fadein">

<div class="content top_tag_content">

<!-- maintitle -->
<h2 class="hide_pc">MAGAZINE<span>雑誌 あきたタウン情報</span></h2>
<!-- //maintitle -->

<!-- the loop -->
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
 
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



<?php endwhile; ?>

</div>
</section>

<?php wp_reset_postdata(); ?>
<?php else : ?>
<?php endif; ?>

<!-- //top_magazine -->




<!-- link -->
<section id="link" class="top_linkbn fadein">

<div class="content">

<ul class="linkbn_list">
<?php
    $args = array(
        'has_password' => false,
        'post_type' => 'bn',
        'post_status' => 'publish',
        'posts_per_page' => -1
      );
    ?>
    <?php
    // the query
    $the_query = new WP_Query( $args ); ?>

    <?php if ( $the_query->have_posts() ) : ?>
    <!-- the loop -->
    <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
    <?php 
 $img = get_post_meta($post->ID, 'linkbnimg', true);
?>
    <li><a href="<?php echo nl2br(get_post_meta($post->ID, 'linkbnurl', true)); ?>" target="<?php echo get_post_meta($post->ID, 'linkbntarget', true); ?>" class="img_hover"><img src="<?php echo wp_get_attachment_url($img) ?>" class="image" alt="<?php the_title(); ?>" loading="lazy"/></a></li>

    <?php endwhile; ?>

    <?php wp_reset_postdata(); ?>
    <?php else : ?>
    <?php endif; ?>
</ul>


</div>

</section>
<!-- //link -->

<!-- 広告掲載について -->
<section id="ad" class="top_ad fadein">

<div class="content">
<div class="ad_bn">
  <a href="https://akita-townjoho.jp/ad/" target="_blank">
  <h3>広告掲載について</h3><p>広告・バナー掲載をお考えの方はこちら</p>
  </a>
  </div>
</div>

</section>
<!-- //広告掲載について -->




<?php get_footer(); ?>
