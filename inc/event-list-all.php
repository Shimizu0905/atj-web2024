<tr>

<td>
<!--title-->
<h4>
  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
<!--PR-->
<?php $fields = SCF::get('prsetting'); ?>
<?php if($fields): ?>
  <!-- 入力がある場合 -->
  <?php foreach($fields as $field): ?>
  （PR）
  <?php endforeach; ?>
<?php endif; ?>
<!--//PR-->
</h4>
<!--//title-->
</td>



<!--開催日時-->
<td>
<?php if (get_post_meta($post->ID, '開催日時', true)) : ?>
<p class="date"><i class="ri-time-line"></i> <?php echo esc_html(get_post_meta($post->ID , '開催日時' ,true)); ?></p>
<?php endif; ?>
</td>
<!--//開催日時-->
<!--場所-->
<td>
<?php if (get_post_meta($post->ID, '場所', true)) : ?>
<p class="place"><i class="ri-map-pin-line"></i> <?php echo esc_html(get_post_meta($post->ID , '場所' ,true)); ?></p>
<?php endif; ?>
</td>
<!--//場所-->


<!--cat--><!--
<td>
<div class="cattag">
<?php
$term = get_the_terms($post->ID,'events-cat');
if ( $term ) {
foreach ( $term as $terms ){
echo '<a href="'.get_term_link($terms).'">'.$terms ->name.'</a>';
}
}
?>
</div>
</td>-->
<!--//cat-->
</tr>