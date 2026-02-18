<?php get_header(); ?>

<section class="pagecontent">


	<div class="content post_container">
		<?php
		if (have_posts()) : // WordPress ループ
			while (have_posts()) : the_post(); // 繰り返し処理開始 
		?>

				<?php remove_filter('the_content', 'wpautop'); ?>


				<!-- title -->
				<h3 class="mar_b_40 txt_center">「猫のいる暮らし」フォトコンテスト</h3>
				<!-- //title -->

				<div class="mar_auto txt_center">
					<p class="mar_b_40">
						「猫のいる暮らし」フォトコンテストの応募受付は、<br class="sp_only">
						終了いたしました。<br>
						たくさんの素敵なご応募をお寄せいただき、<br class="sp_only">
						誠にありがとうございました。
					</p>
					<a href="<?php echo esc_url(home_url('/')); ?>" class="btn_top">
						トップページへ戻る
					</a>
				</div>

			<?php endwhile;
		else : ?>
		<?php endif; ?>

	</div>

</section>

<style>
	.pagecontent .content.post_container .btn_top {
		display: inline-block;
		padding: 14px 36px;
		background-color: #00A5A8;
		color: #fff;
		font-size: 16px;
		font-weight: 500;
		letter-spacing: 0.05em;
		text-decoration: none;
		border-radius: 999px;
		transition: background-color 0.3s ease, transform 0.2s ease;
	}

	.pagecontent .content.post_container .btn_top:hover {
		transform: translateY(2px);
		opacity: 0.8;
	}

	.pagecontent .content.post_container .btn_top:active {
		transform: translateY(0);
		color: #fff;
	}
</style>

<?php get_footer(); ?>