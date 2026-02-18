<div class="content searchform_content">




<div class="content">

<div class="tab_wrap">

<!--通常記事-->
<input id="searchtab_01" type="radio" name="SEARCHTAB" class="tab_switch" checked="checked" /><label class="tab_label" for="searchtab_01">記事検索</label>
<div class="tab_content">

<form method="get" id="searchform" action="<?php bloginfo('url'); ?>">

<!--検索フォーム-->
<input type="text" name="s" id="s" placeholder="キーワード検索"/>
<!--//検索フォーム-->

<div class="searchcat_content">

<!--カテゴリーで絞り込み-->
<div class="searchcat">
<label class="searchcat_title">カテゴリーで絞り込み</label>
<div class="checkbox_content">
<?php
$categories = get_categories(
    array(
        'orderby' => 'id',
        'order' => 'asc',
        'exclude' => array(5,14,15,16,17,19,21,73,649,675),
        'exclude_tree' => array(19,73,649,675)
       ));
foreach($categories as $category) :
?>
<label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
<?php endforeach; ?>
</div>
</div>
<!--//カテゴリーで絞り込み-->

<!--エリアで絞り込み-->
<div class="searchcat">
<label class="searchcat_title">エリアで絞り込み</label>
<div class="checkbox_content">

<div class="searchcat_area">
<?php
	$areacat = array(
	'include' => 710 //707
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
        <label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
		<?php 
		$childs = get_categories(array(
			'parent' => 710, //707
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
	'include' => 711 //708
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
        <label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
		<?php 
		$childs = get_categories(array(
			'parent' => 711, //708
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
	'include' => 712 //709
   );
   $categories = get_categories( $areacat );
	foreach($categories as $category): ?>
        <label><input type="checkbox" name="cat[]" value="<?php echo $category->term_id; ?>"><?php echo $category->name; ?></label>
		<?php 
		$childs = get_categories(array(
			'parent' => 712,//709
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
</div>
<!--//エリアで絞り込み-->



<!--検索ボタン-->
<input type="submit" value="&#xF0D1; 検索" />
<!--//検索ボタン-->


</div>
  
</form>

</div>
<!--通常記事-->
<!--イベント検索-->
<input id="searchtab_02" type="radio" name="SEARCHTAB" class="tab_switch" /><label class="tab_label" for="searchtab_02">イベント検索</label>
<div class="tab_content">

<form method="get" id="searchform2" action="<?php bloginfo('url'); ?>">

<!--検索フォーム-->
<input type="text" name="s" id="s" placeholder="キーワード検索"/>
<input type="hidden" name="post_type" value="events">

<!--//検索フォーム-->

<div class="searchcat_content">

<!--カテゴリーで絞り込み-->
<div class="searchcat">
<label class="searchcat_title">エリアで絞り込み</label>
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

</div>
<!--//カテゴリーで絞り込み-->



<!--検索ボタン-->
<input type="submit" value="&#xF0D1; 検索" />
<!--//検索ボタン-->

</div>
</form>







</div>
<!--イベント検索-->



</div>
<!--//tab_wrap-->







</div>







</div> 
 
 