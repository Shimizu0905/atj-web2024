
<?php
$categorys = get_the_category();
if( $categorys ) {
	foreach( $categorys as $category ) {
		//テスト環境
		//if( $category->parent==4 || $category->term_id ==5 || $category->term_id ==14 || $category->term_id ==16 || $category->term_id ==17 || $category->term_id ==19 || $category->parent==19 || $category->parent==21 || $category->term_id ==37 || $category->parent ==64 || $category->parent==73 || $category->term_id ==73 || $category->term_id ==74 || $category->term_id ==649 || $category->parent ==649 || $category->term_id ==645 || $category->parent ==645  ) { //表示したくないカテゴリのID
		//本番環境
		if( $category->parent==4 || $category->term_id ==5 || $category->parent==6 || $category->parent==7 || $category->parent==8 || $category->term_id ==14 || $category->term_id ==16 || $category->term_id ==17 || $category->term_id ==19 || $category->parent==19 || $category->parent==21 || $category->term_id ==37 || $category->parent ==64 || $category->parent==71 || $category->term_id ==73 || $category->parent==99 || $category->term_id ==649 || $category->parent ==649 || $category->term_id ==675 || $category->term_id ==710 || $category->term_id ==711 || $category->term_id ==712 || $category->parent==730 || $category->parent==731  ) { //表示したくないカテゴリのID

			echo '';
		} else {
			echo '<a href="' . get_category_link($category->cat_ID) . '">#' . $category->name . '</a>';
		}
	}

}; ?>
