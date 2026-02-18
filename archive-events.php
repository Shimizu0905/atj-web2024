<?php get_header(); ?>


<!-- pagecontent -->
<section class="pagecontent">

<div class="content">


<!--archive_title-->
<div class="archive_title">

<!--title-->
<h3>
<?php if( is_month() ) : ?>
<?php echo get_query_var('thisyear'); ?>年<?php echo get_query_var('thismon'); ?>月に開催されるイベント
<?php else : ?>
	イベント情報
<?php endif; ?>
</h3>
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
<!--
<div class="select_cat">
<select name="select" onChange="location.href=value;">
<option>地域</option>
<?php
$terms = get_terms( 'events-cat');
if ($terms && ! is_wp_error($terms)): ?>
<?php foreach($terms as $term): ?>
<option value="<?php echo get_term_link( $term->slug, 'events-cat'); ?>"><?php echo $term->name; ?></option>
<?php endforeach; ?>
<?php endif; ?>
</select>
</div>-->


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



<?php if ( !is_month() ) : ?>


<div class="tab_wrap">

<!--PICKUP-->


<input id="tab_01" type="radio" name="TAB" class="tab_switch" checked="checked" /><label class="tab_label" for="tab_01">PICKUP</label>
<div class="tab_content">



<?php
$today = date('Ymd');
	   $args = array(
		'post_type' => 'events',
		'posts_per_page' => -1,
		'meta_key' => 'recommendeventssetting', //カスタムフィールドのキー
		'meta_value' => 'おすすめイベント', //カスタムフィールドの値
		'meta_query' => array(
					array(
						'relation' => 'AND' ,
						array(
							'meta_key' => 'イベント開催日',
							'orderby' => 'meta_value',
							'order' => 'ASC'
						)
					),
					)
		);
		$the_query = new WP_Query( $args );
	?>

<?php if ( $the_query->have_posts() ) : ?>

<ul class="articlelist top_eventlist eventlist">
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
<?php get_template_part('inc/event-list'); ?>
<?php endwhile; ?>
</ul>
 <?php else : ?>
<div class="mar_t_40 bg2 pad_20">PICKUP情報はありません</div>

<?php endif; ?>
</div>

<!--PICKUP-->

<!--開催中-->


<input id="tab_02" type="radio" name="TAB" class="tab_switch" /><label class="tab_label" for="tab_02">開催中</label>
<div class="tab_content">


<?php
$today = date('Ymd');
	   $args = array(
		'post_type' => 'events',
		'posts_per_page' => -1,
		'meta_key' => 'イベント開催日',
		'orderby' => 'meta_value',
		'order'=> 'ASC',
		'meta_query' => array(
		  'relation' => 'AND',
		  [
			'key' => 'イベント開催日',
			'compare' => '<=',
			'value' => $today,
			'type' => 'DATE'
		  ],
		  [
			'key' => 'イベント終了日',
			'compare' => '>=',
			'value' => $today,
			'type' => 'DATE'
		  ]
		)
				);
		$the_query = new WP_Query( $args );
	?>

<?php if ( $the_query->have_posts() ) : ?>

<ul class="articlelist top_eventlist eventlist">
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
<?php get_template_part('inc/event-list'); ?>
<?php endwhile; ?>
</ul>
 <?php else : ?>
<div class="mar_t_40 bg2 pad_20">開催中のイベント情報はありません</div>

<?php endif; ?>
</div>

<!--開催中-->

<!--開催予定-->
<input id="tab_03" type="radio" name="TAB" class="tab_switch" /><label class="tab_label" for="tab_03">開催予定</label>
<div class="tab_content">


<?php
$today = date('Ymd');
   $args = array(
	'post_type' => 'events',
	'posts_per_page' => -1,
	'meta_key' => 'イベント開催日',
	'orderby' => 'meta_value',
	'order'=> 'ASC',
	'meta_query' => array(
	  'relation' => 'AND',
	  [
		'key' => 'イベント開催日',
		'compare' => '>',
		'value' => $today,
		'type' => 'DATE'
	  ]
	)
			);
	$the_query = new WP_Query( $args );
?>

<?php if ( $the_query->have_posts() ) : ?>

<ul class="articlelist top_eventlist eventlist">
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
<?php get_template_part('inc/event-list'); ?>
<?php endwhile; ?>
</ul>

<?php else : ?>
<div class="mar_t_40 bg2 pad_20">開催予定のイベント情報はありません</div>

<?php endif; ?>
</div>

<!--開催予定-->

</div>
<!--//tab_wrap-->

<?php endif; ?>





</div>
<!-- //content -->


<?php if ( is_month() ) : ?>
<!-- 月別アーカイブ -->
<div class="content pad_t_60">
<?php
	if (have_posts()) : // WordPress ループ?>


<ul class="articlelist top_eventlist eventlist">
<?php while (have_posts()) : the_post(); // 繰り返し処理開始 ?>

<?php get_template_part('inc/event-list'); ?>
<?php 	endwhile;?>

	</ul>
	<?php else : ?>
	<p>お探しの記事は見つかりませんでした。</p>
	<?php endif; ?>


<!-- btn -->
<div class="btn mar_t_60">
<a href="<?php echo home_url('/'); ?>/events/">イベント情報トップ</a>
</div>
<!-- //btn -->
</div>
<!-- //月別アーカイブ -->

<?php else : ?>
<!-- 全てのイベント -->
<div class="content pad_t_60">

<h3>全てのイベント</h3>

<?php
if(get_query_var('paged')){
	$paged=get_query_var('paged');
  }else {
	$paged=1;
  }

   $args = array(
	'post_type' => 'events',
	'posts_per_page' => 50,
	'meta_key' => 'イベント開催日',
	'orderby' => 'meta_value',
	'order'=> 'DESC',
	'paged' => $paged,
			);
	$the_query = new WP_Query( $args );
?>

<?php if ( $the_query->have_posts() ) : ?>

<table class="event_all">
<thead>
<tr><th>イベント名</th><th>開催日時</th><th>開催場所</th></tr>
</thead>
<?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
<?php get_template_part('inc/event-list-all'); ?>
<?php endwhile; ?>
</table>
<!-- pager -->
<?php if( function_exists("the_pagination") ) the_pagination(); ?>
<!-- /pager -->
<?php endif; ?>

<!-- イベント募集フォーム -->
<div class="post_container mar_auto mar_t_60">
<a href="<?php echo home_url('/'); ?>/event-form/" class="img_hover">
<img src="<?php echo get_template_directory_uri(); ?>/images/event-form_bn.png" alt="<?php the_title(); ?>"/>
</a>
</div>
<!-- //イベント募集フォーム -->

</div>



</div>
<!-- //全てのイベント -->

<?php endif; ?>


</section>
<!-- //pagecontent -->



<?php get_footer(); ?>
