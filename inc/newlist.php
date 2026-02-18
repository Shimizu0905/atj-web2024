
<div class="content">

<!-- title -->
<div class="title_content">
<h2>NEW<span>新着記事</span></h2>
</div>
<!-- //title -->


<?php
$args = array(
  'has_password' => false,
  'post_type' => array('events', 'post'),
  'post_status' => 'publish',
  'orderby' => 'date',
  'order' => 'DESC',
  //'orderby' => 'menu_order',
  //'order' => 'ASC',
  'posts_per_page' => 20);
?>
<?php
// the query
$the_query = new WP_Query( $args ); ?>
 
<?php if ( $the_query->have_posts() ) : ?>
<ul class="articlelist newlist">
<!-- the loop -->
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
 

<?php get_template_part('inc/articlelist'); ?>
 
    <?php endwhile; ?>
    <!-- end of the loop -->
  </ul>
<?php wp_reset_postdata(); ?>
<?php else : ?>
<p style="letter-spacing:0;">ただいま準備中です。</p>
<?php endif; ?>




<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>/new/">READ MORE</a>
</div>
<!-- //btn -->


</div>