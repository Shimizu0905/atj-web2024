

<!-- 物件情報 -->
<div class="property_content">


<!-- 成約済み -->
<?php $fields = SCF::get('contracted'); ?>
<?php if($fields): ?><?php foreach($fields as $field): ?>
<img src="<?php echo get_template_directory_uri(); ?>/images/contracted.svg" class="contracted_img"/>
<div class="contracted">
<?php endforeach; ?><?php endif; ?>
<!-- //成約済み -->

<div class="property_title">
<!--cat-->
<span>
<?php
$terms = get_the_terms( $post ->ID, 'property-cat' );
foreach( $terms as $term ) {
  if($term->parent){
    echo $term->name;
  }
}
?></span>
<!--//cat-->
<!--title-->
<h3 class="mar_b_10"><?php the_title(); ?></h3>
<!--//title-->
</div>


<div class="property_access">
<?php if (get_post_meta($post->ID, '賃貸場所', true)) : ?>
<p><i class="ri-map-pin-line"></i><?php echo nl2br(get_post_meta($post->ID, '賃貸場所', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸アクセス', true)) : ?>
  <p><i class="ri-train-line"></i><?php echo nl2br(get_post_meta($post->ID, '賃貸アクセス', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '土地場所', true)) : ?>
<p><i class="ri-map-pin-line"></i><?php echo nl2br(get_post_meta($post->ID, '土地場所', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地アクセス', true)) : ?>
<p><i class="ri-train-line"></i><?php echo nl2br(get_post_meta($post->ID, '土地アクセス', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '中古住宅場所', true)) : ?>
<p><i class="ri-map-pin-line"></i><?php echo nl2br(get_post_meta($post->ID, '中古住宅場所', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅アクセス', true)) : ?>
<p><i class="ri-train-line"></i><?php echo nl2br(get_post_meta($post->ID, '中古住宅アクセス', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'マンション場所', true)) : ?>
<p><i class="ri-map-pin-line"></i><?php echo nl2br(get_post_meta($post->ID, 'マンション場所', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンションアクセス', true)) : ?>
<p><i class="ri-train-line"></i><?php echo nl2br(get_post_meta($post->ID, 'マンションアクセス', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '収益物件場所', true)) : ?>
<p><i class="ri-map-pin-line"></i><?php echo nl2br(get_post_meta($post->ID, '収益物件場所', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件アクセス', true)) : ?>
<p><i class="ri-train-line"></i><?php echo nl2br(get_post_meta($post->ID, '収益物件アクセス', true)); ?></p>
<?php endif; ?>

</div>


<div class="property_info_content">


<?php if (get_post_meta($post->ID, '物件情報画像', true)) : ?>
<!--画像-->
<div class="swiper propertyswiper property_img">
<ul class="swiper-wrapper">
<?php $comments = SCF::get( 'scf-propertyimg' ); foreach ( $comments as $field_name => $field_value ) { 	?>
	<li class="swiper-slide"><?php echo wp_get_attachment_image( $field_value['物件情報画像'],'large'); ?></li>
<?php } ?>
</ul>
<div class="swiper-button-next"></div>
<div class="swiper-button-prev"></div>

<div class="swiper-pagination"></div>
</div>
<!--//画像-->
<?php endif; ?>


<!--property_info-->
<div class="property_info">

<?php if (get_post_meta($post->ID, '賃貸情報説明文', true)) : ?>
<p class="intro"><?php echo nl2br(get_post_meta($post->ID, '賃貸情報説明文', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地説明文', true)) : ?>
<p class="intro"><?php echo nl2br(get_post_meta($post->ID, '土地説明文', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅説明文', true)) : ?>
<p class="intro"><?php echo nl2br(get_post_meta($post->ID, '中古住宅説明文', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション説明文', true)) : ?>
<p class="intro"><?php echo nl2br(get_post_meta($post->ID, 'マンション説明文', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件説明文', true)) : ?>
<p class="intro"><?php echo nl2br(get_post_meta($post->ID, '収益物件説明文', true)); ?></p>
<?php endif; ?>

<!--価格テーブル-->
<table>
<tr>
<?php if (get_post_meta($post->ID, '賃料', true)) : ?>
<th>賃料</th><td><?php echo nl2br(get_post_meta($post->ID, '賃料', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸間取り', true)) : ?>
<th>間取り</th><td><?php echo nl2br(get_post_meta($post->ID, '賃貸間取り', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地価格', true)) : ?>
<th>価格</th><td><?php echo nl2br(get_post_meta($post->ID, '土地価格', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅価格', true)) : ?>
<th>価格</th><td><?php echo nl2br(get_post_meta($post->ID, '中古住宅価格', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅間取', true)) : ?>
<th>間取り</th><td><?php echo nl2br(get_post_meta($post->ID, '中古住宅間取', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション価格', true)) : ?>
<th>価格</th><td><?php echo nl2br(get_post_meta($post->ID, 'マンション価格', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション間取', true)) : ?>
<th>間取り</th><td><?php echo nl2br(get_post_meta($post->ID, 'マンション間取', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件価格', true)) : ?>
<th>価格</th><td><?php echo nl2br(get_post_meta($post->ID, '収益物件価格', true)); ?></td>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件間取', true)) : ?>
<th>間取り</th><td><?php echo nl2br(get_post_meta($post->ID, '収益物件間取', true)); ?></td>
<?php endif; ?>
</tr>
</table>
<!--価格テーブル-->


<?php if (get_post_meta($post->ID, '賃料', true)) : ?>
<!--賃貸-->
<div class="property_details">
<?php if (get_post_meta($post->ID, '共益費', true)) : ?>
<p class="title">共益費</p><p><?php echo nl2br(get_post_meta($post->ID, '共益費', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '駐車料', true)) : ?>
<p class="title">駐車場</p><p><?php echo nl2br(get_post_meta($post->ID, '駐車料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '敷金', true)) : ?>
<p class="title">敷金</p><p><?php echo nl2br(get_post_meta($post->ID, '敷金', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '礼金', true)) : ?>
<p class="title">礼金</p><p><?php echo nl2br(get_post_meta($post->ID, '礼金', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸築年月', true)) : ?>
<p class="title">築年月</p><p><?php echo nl2br(get_post_meta($post->ID, '賃貸築年月', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸専有面積', true)) : ?>
<p class="title">専有面積</p><p><?php echo nl2br(get_post_meta($post->ID, '賃貸専有面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸建物構造', true)) : ?>
<p class="title">建物構造</p><p><?php echo nl2br(get_post_meta($post->ID, '賃貸建物構造', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸部屋番号', true)) : ?>
<p class="title">管理番号</p><p><?php echo nl2br(get_post_meta($post->ID, '賃貸部屋番号', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '入居可能時期', true)) : ?>
<p class="title">入居可能時期</p><p><?php echo nl2br(get_post_meta($post->ID, '入居可能時期', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '賃貸取引形態', true)) : ?>
<p class="title">取引態様</p><p><?php echo nl2br(get_post_meta($post->ID, '賃貸取引形態', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'お問い合わせ店舗', true)) : ?>
<p class="title">お問い合わせ店舗</p><p><?php echo nl2br(get_post_meta($post->ID, 'お問い合わせ店舗', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '賃貸情報カスタム項目', true)) : ?>
<?php
		$group_set = SCF::get( 'scf-property-chintai-custom' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<p class="title"><?php echo esc_html( $field_value['賃貸情報カスタム項目'] ); ?></p><p><?php echo nl2br($field_value['賃貸情報カスタム内容']) ; ?></p>
<?php } ?>
<?php endif; ?>
</div>

<?php if (get_post_meta($post->ID, '賃貸設備', true)) : ?>
<div class="property_details facilities">
<p class="title">設備</p><p><?php echo nl2br(get_post_meta($post->ID, '賃貸設備', true)); ?></p>
</div>
<?php endif; ?>

<!--//賃貸-->
<?php endif; ?>


<?php if (get_post_meta($post->ID, '土地価格', true)) : ?>
<!--土地-->
<div class="property_details">
<?php if (get_post_meta($post->ID, '坪単価', true)) : ?>
<p class="title">坪単価</p><p><?php echo nl2br(get_post_meta($post->ID, '坪単価', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地面積', true)) : ?>
<p class="title">土地面積</p><p><?php echo nl2br(get_post_meta($post->ID, '土地面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地物件種別', true)) : ?>
<p class="title">物件種別</p><p><?php echo nl2br(get_post_meta($post->ID, '土地物件種別', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地権利', true)) : ?>
<p class="title">土地権利</p><p><?php echo nl2br(get_post_meta($post->ID, '土地権利', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地地目', true)) : ?>
<p class="title">地目</p><p><?php echo nl2br(get_post_meta($post->ID, '土地地目', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地現況', true)) : ?>
<p class="title">現況</p><p><?php echo nl2br(get_post_meta($post->ID, '土地現況', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地接道', true)) : ?>
<p class="title">接道状況</p><p><?php echo nl2br(get_post_meta($post->ID, '土地接道', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地私道負担面積', true)) : ?>
<p class="title">私道負担面積</p><p><?php echo nl2br(get_post_meta($post->ID, '土地私道負担面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地都市計画', true)) : ?>
<p class="title">都市計画</p><p><?php echo nl2br(get_post_meta($post->ID, '土地都市計画', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地用途地域', true)) : ?>
<p class="title">用途地域</p><p><?php echo nl2br(get_post_meta($post->ID, '土地用途地域', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地建ぺい率', true)) : ?>
<p class="title">建ぺい率</p><p><?php echo nl2br(get_post_meta($post->ID, '土地建ぺい率', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地容積率', true)) : ?>
<p class="title">容積率</p><p><?php echo nl2br(get_post_meta($post->ID, '土地容積率', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地セットバック', true)) : ?>
<p class="title">セットバック</p><p><?php echo nl2br(get_post_meta($post->ID, '土地セットバック', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地国土法', true)) : ?>
<p class="title">国土法</p><p><?php echo nl2br(get_post_meta($post->ID, '土地国土法', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地法令上の制限', true)) : ?>
<p class="title">法令上の制限</p><p><?php echo nl2br(get_post_meta($post->ID, '土地法令上の制限', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地引渡時期', true)) : ?>
<p class="title">引渡時期</p><p><?php echo nl2br(get_post_meta($post->ID, '土地引渡時期', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地引渡条件', true)) : ?>
<p class="title">引渡条件</p><p><?php echo nl2br(get_post_meta($post->ID, '土地引渡条件', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地小学校区', true)) : ?>
<p class="title">小学校区</p><p><?php echo nl2br(get_post_meta($post->ID, '土地小学校区', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地中学校区', true)) : ?>
<p class="title">中学校区</p><p><?php echo nl2br(get_post_meta($post->ID, '土地中学校区', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地取引態様', true)) : ?>
<p class="title">取引態様</p><p><?php echo nl2br(get_post_meta($post->ID, '土地取引態様', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地仲介手数料', true)) : ?>
<p class="title">仲介手数料</p><p><?php echo nl2br(get_post_meta($post->ID, '土地仲介手数料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '土地情報更新日', true)) : ?>
<p class="title">情報更新日</p><p><?php echo nl2br(get_post_meta($post->ID, '土地情報更新日', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '土地カスタム項目', true)) : ?>
<?php
		$group_set = SCF::get( 'scf-property-land-custom' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<p class="title"><?php echo esc_html( $field_value['土地カスタム項目'] ); ?></p><p><?php echo nl2br($field_value['土地カスタム内容']) ; ?></p>
<?php } ?>
<?php endif; ?>
</div>

<div class="property_details facilities">
<?php if (get_post_meta($post->ID, '土地備考', true)) : ?>
<p class="title">備考</p><p><?php echo nl2br(get_post_meta($post->ID, '土地備考', true)); ?></p>
<?php endif; ?>
</div>
<!--//土地-->
<?php endif; ?>


<?php if (get_post_meta($post->ID, '中古住宅価格', true)) : ?>
<!--中古住宅-->
<div class="property_details">
<?php if (get_post_meta($post->ID, '中古住宅面積', true)) : ?>
<p class="title">延べ床面積</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅物件種別', true)) : ?>
<p class="title">物件種別</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅物件種別', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅土地面積', true)) : ?>
<p class="title">土地面積</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅土地面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅土地権利', true)) : ?>
<p class="title">土地権利</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅土地権利', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅地目', true)) : ?>
<p class="title">地目</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅地目', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅接道', true)) : ?>
<p class="title">接道状況</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅接道', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅私道負担面積', true)) : ?>
<p class="title">私道負担面積</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅私道負担面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅都市計画', true)) : ?>
<p class="title">都市計画</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅都市計画', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅用途地域', true)) : ?>
<p class="title">用途地域</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅用途地域', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅建ぺい率', true)) : ?>
<p class="title">建ぺい率</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅建ぺい率', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅容積率', true)) : ?>
<p class="title">容積率</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅容積率', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅セットバック', true)) : ?>
<p class="title">セットバック</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅セットバック', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅国土法', true)) : ?>
<p class="title">国土法</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅国土法', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅法令上の制限', true)) : ?>
<p class="title">法令上の制限</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅法令上の制限', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅建物構造', true)) : ?>
<p class="title">建物構造</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅建物構造', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅建物階数', true)) : ?>
<p class="title">建物階数</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅建物階数', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅築年月', true)) : ?>
<p class="title">築年月</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅築年月', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅駐車場', true)) : ?>
<p class="title">駐車場</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅駐車場', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅駐車台数', true)) : ?>
<p class="title">駐車台数</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅駐車台数', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅駐車場備考', true)) : ?>
<p class="title">駐車場備考</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅駐車場備考', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅現況', true)) : ?>
<p class="title">現況</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅現況', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅引渡時期', true)) : ?>
<p class="title">引渡時期</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅引渡時期', true)); ?></p>
<?php endif; ?><?php if (get_post_meta($post->ID, '中古住宅引渡条件', true)) : ?>
<p class="title">引渡条件</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅引渡条件', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅小学校区', true)) : ?>
<p class="title">小学校区</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅小学校区', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅中学校区', true)) : ?>
<p class="title">中学校区</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅中学校区', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅取引態様', true)) : ?>
<p class="title">取引態様</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅取引態様', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅仲介手数料', true)) : ?>
<p class="title">仲介手数料</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅仲介手数料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '中古住宅情報更新日', true)) : ?>
<p class="title">情報更新日</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅情報更新日', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '中古住宅カスタム項目', true)) : ?>
<?php
		$group_set = SCF::get( 'scf-property-oldhouse-custom' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<p class="title"><?php echo esc_html( $field_value['中古住宅カスタム項目'] ); ?></p><p><?php echo nl2br($field_value['中古住宅カスタム内容']) ; ?></p>
<?php } ?>
<?php endif; ?>
</div>

<div class="property_details facilities">
<?php if (get_post_meta($post->ID, '中古住宅備考', true)) : ?>
<p class="title">備考</p><p><?php echo nl2br(get_post_meta($post->ID, '中古住宅備考', true)); ?></p>
<?php endif; ?>
</div>
<!--//中古住宅-->
<?php endif; ?>



<?php if (get_post_meta($post->ID, 'マンション価格', true)) : ?>
<!--マンション-->
<div class="property_details">
<?php if (get_post_meta($post->ID, 'マンション管理費', true)) : ?>
<p class="title">管理費</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション管理費', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション修繕積立金', true)) : ?>
<p class="title">修繕積立金</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション修繕積立金', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション面積', true)) : ?>
<p class="title">延べ床面積</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション物件種別', true)) : ?>
<p class="title">物件種別</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション物件種別', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション物件名', true)) : ?>
<p class="title">物件名</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション物件名', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション所在階数', true)) : ?>
<p class="title">所在階数</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション所在階数', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション建物構造', true)) : ?>
<p class="title">建物構造</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション建物構造', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション建物階数', true)) : ?>
<p class="title">建物階数</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション建物階数', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション築年月', true)) : ?>
<p class="title">築年月</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション築年月', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンションバルコニー面積', true)) : ?>
<p class="title">バルコニー面積</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンションバルコニー面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション現況', true)) : ?>
<p class="title">現況</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション現況', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション駐車場', true)) : ?>
<p class="title">駐車場</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション駐車場', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション駐車料', true)) : ?>
<p class="title">駐車料</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション駐車料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション駐車場備考', true)) : ?>
<p class="title">駐車場備考</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション駐車場備考', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション管理会社', true)) : ?>
<p class="title">管理会社</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション管理会社', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション都市計画', true)) : ?>
<p class="title">都市計画</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション都市計画', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション用途地域', true)) : ?>
<p class="title">用途地域</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション用途地域', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション法令上の制限', true)) : ?>
<p class="title">法令上の制限</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション法令上の制限', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション引渡時期', true)) : ?>
<p class="title">引渡時期</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション引渡時期', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション引渡条件', true)) : ?>
<p class="title">引渡条件</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション引渡条件', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション小学校区', true)) : ?>
<p class="title">小学校区</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション小学校区', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション中学校区', true)) : ?>
<p class="title">中学校区</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション中学校区', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション取引態様', true)) : ?>
<p class="title">取引態様</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション取引態様', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション仲介手数料', true)) : ?>
<p class="title">仲介手数料</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション仲介手数料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, 'マンション情報更新日', true)) : ?>
<p class="title">情報更新日</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション情報更新日', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'マンションカスタム項目', true)) : ?>
<?php
		$group_set = SCF::get( 'scf-property-mansion-custom' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<p class="title"><?php echo esc_html( $field_value['マンションカスタム項目'] ); ?></p><p><?php echo nl2br($field_value['マンションカスタム内容']) ; ?></p>
<?php } ?>
<?php endif; ?>
</div>


<div class="property_details facilities">
<?php if (get_post_meta($post->ID, 'マンション設備', true)) : ?>
<p class="title">設備</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション設備', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'マンション備考', true)) : ?>
<p class="title">備考</p><p><?php echo nl2br(get_post_meta($post->ID, 'マンション備考', true)); ?></p>
<?php endif; ?>
</div>
<!--//マンション-->
<?php endif; ?>



<?php if (get_post_meta($post->ID, '収益物件価格', true)) : ?>
<!--収益物件-->
<div class="property_details">
<?php if (get_post_meta($post->ID, '収益物件現況利回り', true)) : ?>
<p class="title">現況利回り</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件現況利回り', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件面積', true)) : ?>
<p class="title">専有面積</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件物件種別', true)) : ?>
<p class="title">物件種別</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件物件種別', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件築年月', true)) : ?>
<p class="title">築年月</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件築年月', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件土地面積', true)) : ?>
<p class="title">土地面積</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件土地面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件土地権利', true)) : ?>
<p class="title">土地権利</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件土地権利', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件地目', true)) : ?>
<p class="title">地目</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件地目', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件接道状況', true)) : ?>
<p class="title">接道状況</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件接道状況', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件私道負担面積', true)) : ?>
<p class="title">私道負担面積</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件私道負担面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件都市計画', true)) : ?>
<p class="title">都市計画</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件都市計画', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件用途地域', true)) : ?>
<p class="title">用途地域</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件用途地域', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件国土法', true)) : ?>
<p class="title">国土法</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件国土法', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件法令上の制限', true)) : ?>
<p class="title">法令上の制限</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件法令上の制限', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件建ぺい率', true)) : ?>
<p class="title">建ぺい率</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件建ぺい率', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件容積率', true)) : ?>
<p class="title">容積率</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件容積率', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件セットバック', true)) : ?>
<p class="title">セットバック</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件セットバック', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件建物構造', true)) : ?>
<p class="title">建物構造</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件建物構造', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件建物階数', true)) : ?>
<p class="title">建物階数</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件建物階数', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件延べ床面積', true)) : ?>
<p class="title">延べ床面積</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件延べ床面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件バルコニー面積', true)) : ?>
<p class="title">バルコニー面積</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件バルコニー面積', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件駐車台数', true)) : ?>
<p class="title">駐車台数</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件駐車台数', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件駐車料', true)) : ?>
<p class="title">駐車料</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件駐車料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件駐車場備考', true)) : ?>
<p class="title">駐車場備考</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件駐車場備考', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件現況', true)) : ?>
<p class="title">現況</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件現況', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件引渡時期', true)) : ?>
<p class="title">引渡時期</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件引渡時期', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件引渡条件', true)) : ?>
<p class="title">引渡条件</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件引渡条件', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件満室時利回り', true)) : ?>
<p class="title">満室時利回り</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件満室時利回り', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件取引態様', true)) : ?>
<p class="title">取引態様</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件取引態様', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件仲介手数料', true)) : ?>
<p class="title">仲介手数料</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件仲介手数料', true)); ?></p>
<?php endif; ?>
<?php if (get_post_meta($post->ID, '収益物件情報更新日', true)) : ?>
<p class="title">情報更新日</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件情報更新日', true)); ?></p>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '収益物件カスタム項目', true)) : ?>
<?php
		$group_set = SCF::get( 'scf-property-profitable-custom' );
		foreach ( $group_set as $field_name => $field_value ) {
?>
<p class="title"><?php echo esc_html( $field_value['収益物件カスタム項目'] ); ?></p><p><?php echo nl2br($field_value['収益物件カスタム内容']) ; ?></p>
<?php } ?>
<?php endif; ?>

</div>


<div class="property_details facilities">
<?php if (get_post_meta($post->ID, '収益物件備考', true)) : ?>
<p class="title">備考</p><p><?php echo nl2br(get_post_meta($post->ID, '収益物件備考', true)); ?></p>
<?php endif; ?>
</div>
<!--//収益物件-->
<?php endif; ?>

<!--//property_details-->


</div>
<!--//property_info-->

</div>
<!--//property_info_content-->


<?php $fields = SCF::get('contracted'); ?>
<?php if ($fields): ?>
<?php foreach($fields as $field): ?>
<?php endforeach; ?>
<?php else: ?>

<?php if (get_post_meta($post->ID, '賃貸リンク', true)) : ?>
<div class="btn property_btn">
<a href="<?php echo nl2br(get_post_meta($post->ID, '賃貸リンク', true)); ?>" target="_blank" class="btn">詳しくはこちら</a>
</div>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '土地リンク', true)) : ?>
<div class="btn property_btn">
<a href="<?php echo nl2br(get_post_meta($post->ID, '土地リンク', true)); ?>" target="_blank" class="btn">詳しくはこちら</a>
</div>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '中古住宅リンク', true)) : ?>
<div class="btn property_btn">
<a href="<?php echo nl2br(get_post_meta($post->ID, '中古住宅リンク', true)); ?>" target="_blank" class="btn">詳しくはこちら</a>
</div>
<?php endif; ?>

<?php if (get_post_meta($post->ID, 'マンションリンク', true)) : ?>
<div class="btn property_btn">
<a href="<?php echo nl2br(get_post_meta($post->ID, 'マンションリンク', true)); ?>" target="_blank" class="btn">詳しくはこちら</a>
</div>
<?php endif; ?>

<?php if (get_post_meta($post->ID, '収益物件リンク', true)) : ?>
<div class="btn property_btn">
<a href="<?php echo nl2br(get_post_meta($post->ID, '収益物件リンク', true)); ?>" target="_blank" class="btn">詳しくはこちら</a>
</div>
<?php endif; ?>

<?php endif; ?>


<!-- 成約済み -->
<?php $fields = SCF::get('contracted'); ?>
<?php if($fields): ?><?php foreach($fields as $field): ?>
</div>
<?php endforeach; ?><?php endif; ?>
<!-- //成約済み -->


</div>
<!-- //物件情報 -->