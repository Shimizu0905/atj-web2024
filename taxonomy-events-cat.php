<?php get_header(); ?>


<!-- pagecontent -->
<section class="pagecontent">

<div class="content">


<!--archive_title-->
<div class="archive_title">

<!--title-->
<h3><?php single_term_title(); ?>エリアのイベント</h3>
<!--//title-->


<!--select_cat_content-->
<div class="select_cat_content">

<div class="select_cat">
<select name="archive-dropdown" onChange='document.location.href=this.options[this.selectedIndex].value;'> 
	<option value="">開催月</option>
	<?php 
		my_get_month_archives( array(
		'date_field' => 'イベント開催日', //カスタムフィールドのフィールド名を記述
		) );
	?>
</select>
</div>

<!-- 検索 -->
<div class="search_word">
<form method="get" id="searchform" action="<?php echo home_url('/'); ?>">
  <input type="text" name="s" id="s" value="<?php the_search_query(); ?>" placeholder="イベント検索" />
  <input type="hidden" name="post_type" value="events">
  <input type="submit" value="検索" id="searchsubmit" accesskey="f" />
</form>
</div>
<!-- //検索 -->

</div>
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
<?php 
  $my_tax = 'events-cat';  //取得したいタクソノミー名
  $parent_terms = get_terms( $my_tax, array('hide_empty' => false, 'parent' => 0) );  //第一階層のタームだけ取得
  if ( !empty( $parent_terms ) ) :

    //第1ループ
    foreach ( $parent_terms as $pt ) : 
      $pt_id = $pt->term_id;
      $pt_name = $pt->name;
      $pt_url = $pt->slug;
?>
      <div class="searchcat_area">
<label><input type="checkbox" name="events-cat[]" value="<?php echo $pt_url; ?>"><?php echo $pt_name; ?></label>
        <?php 
          $child_terms = get_terms( $my_tax, array('hide_empty' => false, 'parent' => $pt_id) );
          if ( !empty( $child_terms ) ) :?>
            <div class="searchcat_child">

           <?php foreach($child_terms as $ct): ?>
            <?php
              $ct_id = $ct->term_id;
              $ct_name = $ct->name;
              $ct_url = $ct->slug;
        ?>
<label><input type="checkbox" name="events-cat[]" value="<?php echo $ct_url; ?>"><?php echo $ct_name; ?></label>
<?php endforeach; ?>
</div>
		<?php endif; ?>
      </div>
<?php
    endforeach;  //End : 第1ループ
  endif;
?>
</div>
<!--検索ボタン-->
<input type="submit" value="&#xF0D1; 検索" />
<!--//検索ボタン-->

  
</form>
<!--//検索-->
</div>
<!--//エリアで絞り込み-->

<!-- 出力したい内容をループで回す -->

<ul class="articlelist top_eventlist eventlist">
<?php if (have_posts()) :
	while (have_posts()) :
	the_post();
	get_template_part('inc/event-list');
	endwhile;
	endif;
?>
</ul>
<?php wp_reset_postdata(); ?>



<!-- pager -->
<?php if( function_exists("the_pagination") ) the_pagination(); ?>
<!-- /pager -->


<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>/events/">イベント情報トップ</a>
</div>
<!-- //btn -->


<!-- イベント募集フォーム -->
<div class="post_container mar_auto mar_t_60">
<a href="<?php echo home_url('/'); ?>/event-form/" class="img_hover">
<img src="<?php echo get_template_directory_uri(); ?>/images/event-form_bn.png" alt="<?php the_title(); ?>"/>
</a>
</div>
<!-- //イベント募集フォーム -->

</div>
<!-- //content -->

</section>
<!-- //pagecontent -->



<?php get_footer(); ?>
