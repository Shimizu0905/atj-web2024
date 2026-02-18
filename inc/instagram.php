<?php

//////////////////////
/*     初期設定     */
//////////////////////

// 投稿の最大取得数
$max_posts      = 12;

// Graph API の URL
$graph_api      = 'https://graph.facebook.com/v17.0/';

// ビジネスID
$ig_buisiness   = '17841404695285454';

// 取得するフィールドの設定
$fields         = 'media_count,media.limit('. $max_posts. '){media_url,media_type,permalink,thumbnail_url}';

// 無期限のページアクセストークン（環境変数 INSTAGRAM_ACCESS_TOKEN または wp-config.php の定数で設定）
$access_token   = defined('INSTAGRAM_ACCESS_TOKEN') ? INSTAGRAM_ACCESS_TOKEN : (getenv('INSTAGRAM_ACCESS_TOKEN') ?: '');

// キャッシュ時間の設定 (最短更新間隔 [sec])
// 更新頻度が高いと Graph API の時間当たりの利用制限に引っかかる可能性があるので、30sec以上を推奨
$cache_lifetime = 360;

//////////////////////
/* 初期設定ここまで */
//////////////////////



//////////////////////
/*     取得処理     */
//////////////////////

/*
  キャッシュしておいたファイルが指定時間以内に更新されていたらキャッシュしたファイルのデータを使用する
  指定時間以上経過していたら新たに Instagaram Graph API へリクエストする
*/

// キャッシュ用のディレクトリが存在するか確認
// なければ作成する
if(!file_exists(dirname(__FILE__). '/cache/')){
	if(mkdir(dirname(__FILE__). '/cache/', 0774)){
		chmod(dirname(__FILE__). '/cache/', 0774);
	}
}

// キャッシュファイルの最終更新日時を取得
$cache_lastmodified = @filemtime(dirname(__FILE__). '/cache/instagram_graph_api.dat');

// 更新日時の比較
if(!$cache_lastmodified){
	// Graph API から JSON 形式でデータを取得
	$ig_json = @file_get_contents($graph_api. $ig_buisiness. '?fields='. $fields. '&access_token='. $access_token);
	// 取得したデータをキャッシュに保存する
	file_put_contents(dirname(__FILE__). '/cache/instagram_graph_api.dat', $ig_json, LOCK_EX);
} else{
	if(time() - $cache_lastmodified > $cache_lifetime){
		// キャッシュの最終更新日時がキャッシュ時間よりも古い場合は再取得する
		$ig_json = @file_get_contents($graph_api. $ig_buisiness. '?fields='. $fields. '&access_token='. $access_token);
		// 取得したデータをキャッシュに保存する
		file_put_contents(dirname(__FILE__). '/cache/instagram_graph_api.dat', $ig_json, LOCK_EX);
	} else{
		// キャッシュファイルが新しければキャッシュデータを使用する
		$ig_json = @file_get_contents(dirname(__FILE__). '/cache/instagram_graph_api.dat');
	}
}

// 取得したJSON形式データを配列に展開する
if($ig_json){
	$ig_data = json_decode($ig_json);
	if(isset($ig_data->error)){
		$ig_data = null;
	}
}

// データ取得に失敗した場合
if(!$ig_json || !$ig_data){
}

//////////////////////
/*     HTML生成     */
//////////////////////

?>

<?php
	if(is_array($ig_data->media->data)){
		foreach($ig_data->media->data as $post){
?>

<li class="col_6 mar_b_10"><a href="<?php echo $post->permalink; ?>" target="_blank" class="img_hover">
<video data-src="<?php echo $post->media_url; ?>" autoplay playsinline muted poster="<?php if($post->media_type=='VIDEO'){ echo $post->thumbnail_url; }else{ echo $post->media_url; } ?>" class="image lozad"></video>
</a></li>

<?php
		}
	}
?>