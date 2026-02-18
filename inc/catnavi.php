
<div class="catnavi_container">

<ul>

<li><a href="<?php echo home_url('/'); ?>new/">すべての記事</a></li>

<!-- グルメ -->
<?php
	$gourmet = array(
    'orderby' => 'id',
    'order' => 'asc',
    'include' => 4
   );
   $categories = get_categories( $gourmet );
	foreach($categories as $category): ?>
	<li>
		<a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a>
		<?php 
		$childs = get_categories('child_of='.$category->term_id);
		if($childs):
		?>
		<ul>
			<?php foreach($childs as $child): ?>
			<li>
				<a href="<?php echo get_category_link($child->term_id); ?>"><?php echo $child->name; ?></a>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
	</li>
	<?php endforeach; ?>
<!-- グルメ -->
</ul>


<!-- その他 -->
<ul>
<?php
	$catnaviargs = array(
    'orderby' => 'id',
    'order' => 'asc',
    'exclude' => array(4,5,14,15,16,17,19,21,73,74,156,645,675),
    'exclude_tree' => array(4,19,73,645,649,675)
   );
   $categories = get_categories( $catnaviargs );
	foreach($categories as $category): ?>
	<li>
		<a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a>
		<?php 
		$childs = get_categories('child_of='.$category->term_id);
		if($childs):
		?>
		<ul>
			<?php foreach($childs as $child): ?>
			<li>
				<a href="<?php echo get_category_link($child->term_id); ?>"><?php echo $child->name; ?></a>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
	</li>
	<?php endforeach; ?>

<li><a href="<?php echo home_url('/'); ?>postcategory/post-feature/">特集</a></li>
<li><a href="<?php echo home_url('/'); ?>postcategory/post-open/">オープン</a></li>
<li><a href="<?php echo home_url('/'); ?>postcategory/post-news/">ニュース</a></li>


</ul>
<!-- その他 -->

<!-- 記事カテゴリー -->
<ul>
<?php
	$areacat = array(
	'include' => 675
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
		<?php 
		$childs = get_categories(array(
			'parent' => 675,
			'orderby' => 'id',
			'order' => 'asc',
		   ));
		if($childs):
		?>
			<?php foreach($childs as $child): ?>
			<li>
				<a href="<?php echo get_category_link($child->term_id); ?>"><?php echo $child->name; ?></a>
			</li>
			<?php endforeach; ?>
		<?php endif; ?>
	<?php endforeach; ?>
</ul>
<!-- //記事カテゴリー -->
<!-- エリア別 -->
<ul>
<?php
	$areacat = array(
	'include' => 73
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
	<li>
		<a href="<?php echo get_category_link($category->term_id); ?>"><?php echo $category->name; ?></a>
		<?php 
		$childs = get_categories(array(
			'parent' => 73,
			'orderby' => 'id',
			'order' => 'asc',
		   ));
		if($childs):
		?>
		<ul>
			<?php foreach($childs as $child): ?>
			<li>
				<a href="<?php echo get_category_link($child->term_id); ?>"><?php echo $child->name; ?></a>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endif; ?>
	</li>
	<?php endforeach; ?>
</ul>
<!-- エリア別 -->


<!-- イベント情報 -->
<ul>
<li><a href="<?php echo home_url('/'); ?>events/">イベント情報</a>
<ul>
<?php
$terms = get_terms( 'events-cat',
array(
    'orderby' => 'id',
    'order' => 'asc',
	'parent' => 0
));
if ($terms && ! is_wp_error($terms)): ?>
<?php foreach($terms as $term): ?>
<li><a href="<?php echo get_term_link( $term->slug, 'events-cat'); ?>"><?php echo $term->name; ?></a></li>
<?php endforeach; ?>
<?php endif; ?>
</ul>
</li>
</ul>
<!-- イベント情報 -->


</div>