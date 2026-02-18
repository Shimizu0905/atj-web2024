
<?php $categorys = get_the_category();
foreach($categorys as $category){
if($category->parent==49)://19
foreach ( $categorys as $tax ) :
	// カテゴリに設定されたカスタムフィールド情報を取得します。
	$cat_img = SCF::get_term_meta( $tax->term_id, 'category', 'writerimg' );
	// 画像のURLを取得します。
	$img_url = wp_get_attachment_image_src($cat_img, 'writerthumb');
	if($img_url):
	?>
<div class="writer">
<div class="writerthumb">
<img src="<?php echo $img_url[0] ?>" alt="<?php echo $tax->name; ?>">
</div>
<p><?php echo $tax->name; ?></p>
</div>
<?php
	endif;
endforeach;
endif;
}; ?>
