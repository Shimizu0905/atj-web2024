
<?php
$args = array(
  'has_password' => false,
  'post_type' => 'property',
  'tax_query' => array(
      array(
          'taxonomy' => 'property-cat',
          'field' => 'slug',
          'terms' => 'fudosan'
      )
      ),
  'post_status' => 'publish',
    //'orderby' => 'date',
    //'order' => 'DESC',
    'orderby' => 'menu_order',
    'order' => 'ASC',
  'posts_per_page' => -1);
?>
<?php
// the query
$the_query = new WP_Query( $args ); ?>
 
<?php if ( $the_query->have_posts() ) : ?>

<!-- the loop -->
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
 
<?php get_template_part('inc/property-single'); ?>
 
    <?php endwhile; ?>
    <!-- end of the loop -->

<?php wp_reset_postdata(); ?>
<?php else : ?>
<p style="letter-spacing:0;">ただいま準備中です。</p>
<?php endif; ?>


