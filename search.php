<?php get_header(); ?>

<!-- archive -->
<section class="pagecontent">

<!--content-->
<div class="content">

<!--archive_title-->
<div class="archive_title">


<?php
$s = $_GET['s'];

  if ( isset($_GET['cat']) ) {
    $catnum = $_GET['cat'];
  } else {
    $catnum = "";
  }

  if ( isset($_GET['events-cat']) ) {
    $post_tag = $_GET['events-cat'];
  } else {
    $post_tag = "";
  }

//meta_query用
if($catnum){
    $taxquerysp[] = array(
            'taxonomy'=>'category',
            'terms'=> $catnum,
            'include_children'=>false,
            'field'=>'term_id',
            'operator'=>'AND'
            );
}

//tax_query用
if($post_tag){
  $taxquerysp[] = array(
          'taxonomy'=>'events-cat',
          'terms'=> $post_tag,
          'include_children'=>false,
          'field'=>'slug',
          'operator'=>'AND'
          );
}
?>



<h3><?php if($s){ ?>キーワード：<?php echo the_search_query(); ?>　<?php } ?>
<?php
if (is_array($catnum)) { ?>カテゴリ：<?php
foreach($catnum as $val){
if ($val === end($catnum)) {
echo get_cat_name($val)."　";
    }else{
echo get_cat_name($val).", ";
}
}
}
 ?>
<?php
if (is_array($post_tag)) { ?>地域：<?php
foreach($post_tag as $val){
if ($val === end($post_tag)) {
echo get_term_by('slug',$val,"events-cat")->name;
    }else{
echo get_term_by('slug',$val,"events-cat")->name.", ";
}
}
}
 ?>
 の検索結果</h3>



</div>
<!--//archive_title-->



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
<section id="top_ranking" class="top_ranking pad_t_60 pad_b_100 fadein">
<?php get_template_part('inc/ranklist'); ?>
</section>
<!-- //top_ranking -->

<!-- top_new -->
<section id="top_new" class="top_new  pad_t_60 pad_b_100 fadein">
<?php get_template_part('inc/newlist'); ?>
</section>
<!-- //top_new -->



<?php get_footer(); ?>
