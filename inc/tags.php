
<?php
$tags = get_the_tags();
if ( $tags ) {
  foreach ( $tags as $tag ) {
    echo '<a href="' . get_tag_link($tag->term_id) . '">#' . $tag->name . '</a>';
    echo ' '; 

  }
}
?>