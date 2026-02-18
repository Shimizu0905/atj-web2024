
<div class="tab_wrap">


<!--おすすめ-->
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

<!--おすすめ-->

<!--開催中-->


<input id="tab_02" type="radio" name="TAB" class="tab_switch" /><label class="tab_label" for="tab_02">開催中</label>
<div class="tab_content">


<?php
$today = date('Ymd');
	   $args = array(
		'post_type' => 'events',
		'posts_per_page' => 8,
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
	'posts_per_page' => 8,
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