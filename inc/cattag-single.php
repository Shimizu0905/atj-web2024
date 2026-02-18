<?php
$categorys = get_the_category();
if( $categorys ) {
	foreach( $categorys as $category ) {
		if( $category->term_id ==14 || $category->term_id ==17 || $category->term_id ==19 || $category->parent ==19 || $category->term_id ==73 || $category->term_id ==649 || $category->term_id ==675 ) { //表示したくないカテゴリのID
			echo '';
		} else {
			echo '<a href="' . get_category_link($category->cat_ID) . '">#' . $category->name . '</a>';
		}
	}

}; ?>
<?php
$tags = get_the_tags();
if ( $tags ) {
  foreach ( $tags as $tag ) {
    echo '<a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a>';
    echo ' '; 

  }
}
?>