
<div class="content">

<!-- title -->
<div class="title_content">
<h2>RANKING<span>アクセスランキング</span></h2>
</div>
<!-- //title -->


<div class="tab_wrap">

<!--総合-->
<input id="ranktab_01" type="radio" name="RANKTAB" class="tab_switch" checked="checked" /><label class="tab_label" for="ranktab_01">総合</label>
<div class="tab_content">


<!--ranklist_content-->
<div class="ranklist_content">
<?php
 $wpp = array (
 'range' => 'monthly',
 'limit' => 10,
 'post_type' => 'post,events',
 'order_by' => 'views',
 'title_length' => '50',
 'stats_date' => '1',
 'stats_date_format' => 'Y.m.d',
 'stats_views' => '0',
 'thumbnail_width' => '680',
 'thumbnail_height' => '500',
 'wpp_start' => '<ul class="articlelist ranklist">',
 'wpp_end' => '</ul>',
 'post_html' => '<li>
<div class="thumb_content rankthumb_content">
<a href="{url}"><div class="thumb_img rankthumb">{thumb_img}</div></a>
<span class="badge_rank"></span>
</div>
<h4 class="txt_bold"><a href="{url}">{text_title}</a></h4>
<p class="date">{date}</p>
</li>',
); ?>
<?php wpp_get_mostpopular($wpp); ?>
</div>
<!--//ranklist_content-->


</div>
<!--総合-->




<!--グルメ-->
<input id="ranktab_02" type="radio" name="RANKTAB" class="tab_switch" /><label class="tab_label" for="ranktab_02">グルメ</label>
<div class="tab_content">

<!--ranklist_content-->
<div class="ranklist_content">
<?php
 $wpp = array (
 'range' => 'monthly',
 'cat' => '4',//4 local39
 'limit' => 10,
 'post_type' => 'post',
 'order_by' => 'views',
 'title_length' => '50',
 'stats_date' => '1',
 'stats_date_format' => 'Y.m.d',
 'stats_views' => '0',
 'thumbnail_width' => '680',
 'thumbnail_height' => '500',
 'wpp_start' => '<ul class="articlelist ranklist">',
 'wpp_end' => '</ul>',
 'post_html' => '<li>
<div class="thumb_content rankthumb_content">
<a href="{url}"><div class="thumb_img rankthumb">{thumb_img}</div></a>
<span class="badge_rank"></span>
</div>
<h4 class="txt_bold"><a href="{url}">{text_title}</a></h4>
<p class="date">{date}</p>
</li>',
); ?>
<?php wpp_get_mostpopular($wpp); ?>
</div>
<!--//ranklist_content-->
</div>
<!--グルメ-->


<!--イベント-->
<input id="ranktab_03" type="radio" name="RANKTAB" class="tab_switch" /><label class="tab_label" for="ranktab_03">イベント</label>
<div class="tab_content">

<!--ranklist_content-->
<div class="ranklist_content">
<?php
 $wpp = array (
 'range' => 'monthly',
 'limit' => 10,
 'post_type' => 'events',
 'order_by' => 'views',
 'title_length' => '50',
 'stats_date' => '1',
 'stats_date_format' => 'Y.m.d',
 'stats_views' => '0',
 'thumbnail_width' => '680',
 'thumbnail_height' => '500',
 'wpp_start' => '<ul class="articlelist ranklist">',
 'wpp_end' => '</ul>',
 'post_html' => '<li>
<div class="thumb_content rankthumb_content">
<a href="{url}"><div class="thumb_img rankthumb">{thumb_img}</div></a>
<span class="badge_rank"></span>
</div>
<h4 class="txt_bold"><a href="{url}">{text_title}</a></h4>
<p class="date">{date}</p>
</li>',
); ?>
<?php wpp_get_mostpopular($wpp); ?>
</div>
<!--//ranklist_content-->
</div>
<!--イベント-->

</div>
<!--//tab_wrap-->




</div>