<?php get_header(); ?>

<!-- archive -->
<section class="pagecontent">

<!--content-->
<div class="content">

<!--archive_title-->
<div class="archive_title">



<!--//カテゴリ名-->
<h3><?php single_term_title(); ?></h3>


<!--select_cat_content--><!--
<div class="select_cat_content">


<div class="select_cat">
<select name="select" onChange="location.href=value;">
<option>エリアで絞り込み</option>
<?php
$terms = get_terms( 'category', array( 'parent' => 73 ) );
if ($terms && ! is_wp_error($terms)): ?>
<?php foreach($terms as $term): ?>
<option value="<?php echo get_term_link( $term->slug, 'category'); ?>"><?php echo $term->name; ?></option>
<?php endforeach; ?>
<?php endif; ?>
</select>
</div>

</div>-->
<!--//select_cat_content-->

</div>
<!--//archive_title-->

<!--エリアで絞り込み-->
<input id="block-01" type="checkbox" class="areasearchtoggle">
<label class="areasearchtitle" for="block-01"><i class="ri-map-pin-line"></i> エリアで絞り込み</label>
<div class="areasearch_content searchform_content">
<!--検索-->
<form method="get" id="searchform" action="<?php bloginfo('url'); ?>">

<div class="checkbox_content">

<div class="searchcat_area">
<?php
	$areacat = array(
	'include' => 711
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
        <label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
		<?php 
		$childs = get_categories(array(
			'parent' => 711,
			'orderby' => 'id',
			'order' => 'asc',
		   ));
		if($childs):
		?>
    <div class="searchcat_child">
			<?php foreach($childs as $child): ?>
<label><input type="checkbox" name="cat[]" value="<?php echo $child->term_id; ?>"><?php echo $child->name; ?></label>
    <?php endforeach; ?>
</div>

		<?php endif; ?>
	<?php endforeach; ?>

</div>

<div class="searchcat_area">
<?php
	$areacat = array(
	'include' => 710
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
        <label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
		<?php 
		$childs = get_categories(array(
			'parent' => 710,
			'orderby' => 'id',
			'order' => 'asc',
		   ));
		if($childs):
		?>
    <div class="searchcat_child">
			<?php foreach($childs as $child): ?>
<label><input type="checkbox" name="cat[]" value="<?php echo $child->term_id; ?>"><?php echo $child->name; ?></label>
    <?php endforeach; ?>
</div>
		<?php endif; ?>
	<?php endforeach; ?>
</div>

<div class="searchcat_area">
<?php
	$areacat = array(
	'include' => 712
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
        <label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
		<?php 
		$childs = get_categories(array(
			'parent' => 712,
			'orderby' => 'id',
			'order' => 'asc',
		   ));
		if($childs):
		?>
    <div class="searchcat_child">
			<?php foreach($childs as $child): ?>
<label><input type="checkbox" name="cat[]" value="<?php echo $child->term_id; ?>"><?php echo $child->name; ?></label>
    <?php endforeach; ?>
</div>
		<?php endif; ?>
	<?php endforeach; ?>
</div>

<div class="searchcat_area">
<label><input type="checkbox" name="cat[]" value="713">県外</label>
</div>


</div>
<!--検索ボタン-->
<input type="submit" value="&#xF0D1; 検索" />
<!--//検索ボタン-->

  
</form>
<!--//検索-->
</div>
<!--//エリアで絞り込み-->











<ul class="articlelist archive">


  <?php
	if (have_posts()) : // WordPress ループ
		while (have_posts()) : the_post(); // 繰り返し処理開始 ?>


<?php get_template_part('inc/articlelist'); ?>

	<?php 	endwhile;
	else : ?>
	<li>お探しの記事は見つかりませんでした。</li>
	<?php endif; ?>

</ul>

<!-- pager -->
<?php if( function_exists("the_pagination") ) the_pagination(); ?>
<!-- /pager -->

</div>
<!--//content-->

</section>
<!-- //pagecontent -->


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
