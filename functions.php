<?php
// -----------------------管理画面カスタマイズ-----------------------

//サイドメニュー順番
function custom_menu_order($menu_ord)
{
    if (!$menu_ord) return true;
    return array(
        'index.php', // ダッシュボード
        'separator1', // 仕切り
        'edit.php', // 投稿
        'edit.php?post_type=events', // イベント情報
        'edit.php?post_type=info', // お知らせ
        'edit.php?post_type=slider', // スライドショー
        'edit.php?post_type=tags', // 注目タグ
        'edit.php?post_type=magazine', // 雑誌
        'edit.php?post_type=bn', // バナー
        'edit.php?post_type=property', // 物件情報
        'edit.php?post_type=page', // 固定ページ
        'separator2', // 仕切り
        'upload.php', // メディア
        'plugins.php', // プラグイン
        'users.php', // ユーザー
        'themes.php', // 外観
        'tools.php', // ツール
        'options-general.php', // 設定
        'separator-last', // 仕切り
        'edit.php?post_type=mw-wp-form', // mw-wp-form
    );
}
add_filter('custom_menu_order', 'custom_menu_order');
add_filter('menu_order', 'custom_menu_order');

// サイドメニューの項目を非表示にする
function remove_menu()
{
    remove_menu_page('edit-comments.php'); // コメント
}
add_action('admin_menu', 'remove_menu');



// 投稿画面の項目を非表示にする
function remove_default_post_screen_metaboxes()
{
    //if (!current_user_can('administrator')) { // level10以下のユーザーの場合メニューをremoveする
    remove_meta_box('postexcerpt', 'post', 'normal'); // 抜粋
    remove_meta_box('commentstatusdiv', 'post', 'normal'); // ディスカッション
    remove_meta_box('commentsdiv', 'post', 'normal'); // コメント
    remove_meta_box('trackbacksdiv', 'post', 'normal'); // トラックバック
    remove_meta_box('authordiv', 'post', 'normal'); // 作成者
    remove_meta_box('postcustom', 'post', 'normal'); // カスタムフィールド
    //}
}
add_action('admin_menu', 'remove_default_post_screen_metaboxes');


// 投稿画面の項目を非表示にする（gutenberg）
function remove_post_support()
{
    //remove_post_type_support('post','title');           // タイトル
    // remove_post_type_support('post','editor');          // 本文
    remove_post_type_support('post', 'author');          // 作成者
    //remove_post_type_support('post','thumbnail');       // アイキャッチ画像
    remove_post_type_support('post', 'excerpt');         // 抜粋
    remove_post_type_support('post', 'trackbacks');      // トラックバック
    //remove_post_type_support('post','custom-fields');   // カスタムフィールド
    remove_post_type_support('post', 'comments');        // コメント
    //remove_post_type_support('post','revisions');       // リビジョン
    remove_post_type_support('post', 'page-attributes'); // 表示順
    remove_post_type_support('post', 'post-formats');    // 投稿フォーマット
    //unregister_taxonomy_for_object_type( 'category', 'post' ); // カテゴリ
    unregister_taxonomy_for_object_type('post_tag', 'post'); // タグ
}
add_action('init', 'remove_post_support');


// ダッシュボードにHTMLを追加
add_action('wp_dashboard_setup', 'my_custom_dashboard_widgets');

function my_custom_dashboard_widgets()
{
    if (current_user_can('administrator')) {
        global $wp_meta_boxes;
        wp_add_dashboard_widget('custom_help_widget', 'ショートカット', 'dashboard_text');
    }
    function dashboard_text()
    {
        echo '
    <h4><span class="dashicons dashicons-admin-post"></span> 記事の編集</h4>
    <p>・<a href="post-new.php">新しく記事を書く</a></p>
    <p>・<a href="edit.php">記事一覧を見る</a></p>
    <p>・<a href="edit-tags.php?taxonomy=category">カテゴリーの追加・編集</a></p>
    <p>・<a href="options-general.php?page=slightly-troublesome-permalink%2Fslightly-troublesome-permalink.php">カテゴリー優先度の設定</a></p>
    <h4><span class="dashicons dashicons-calendar-alt"></span> イベント情報</h4>
    <p>・<a href="post-new.php?post_type=events">新しく記事を書く</a></p>
    <p>・<a href="edit.php?post_type=events">記事一覧を見る</a></p>
    <h4><span class="dashicons dashicons-format-gallery"></span> スライドショー</h4>
    <p>・<a href="post-new.php?post_type=slider">新しく画像を追加</a></p>
    <p>・<a href="edit.php?post_type=slider">スライドショーを編集する</a></p>
    <h4><span class="dashicons dashicons-info"></span> お知らせ</h4>
    <p>・<a href="post-new.php?post_type=info">新しく記事を書く</a></p>
    <p>・<a href="edit.php?post_type=info">記事一覧を見る</a></p>
    <h4><span class="dashicons dashicons-tag"></span> 注目タグ</h4>
    <p>・<a href="edit.php?post_type=tags">タグを編集</a></p>
    <h4><span class="dashicons dashicons-book"></span> 雑誌情報</h4>
    <p>・<a href="post-new.php?post_type=magazine">新しく記事を書く</a></p>
    <p>・<a href="edit.php?post_type=magazine">記事一覧を見る</a></p>
    <h4><span class="dashicons dashicons-admin-links"></span> リンクバナー</h4>
    <p>・<a href="post-new.php?post_type=bn">新しく記事を書く</a></p>
    <p>・<a href="edit.php?post_type=bn">記事一覧を見る</a></p>
    <h4><span class="dashicons dashicons-building"></span> 物件情報</h4>
    <p>・<a href="post-new.php?post_type=property">新しく記事を書く</a></p>
    <p>・<a href="edit.php?post_type=property">記事一覧を見る</a></p>
    ';
    }
}


// loginロゴ変更
function custom_login_logo()
{
    echo '<style type="text/css">h1 a{ background: url(' . get_bloginfo('template_directory') . '/images/logo.svg) center top no-repeat !important; background-size:320px auto  !important; width:320px !important; height:140px  !important; }</style>';
}
add_action('login_head', 'custom_login_logo');

// フッターWordPressリンクを非表示に
function custom_admin_footer()
{
    echo '';
}
add_filter('admin_footer_text', 'custom_admin_footer');

// 管理バーの項目を非表示
function remove_admin_bar_menu($wp_admin_bar)
{
    $wp_admin_bar->remove_node('wp-logo'); // Wpロゴ
    $wp_admin_bar->remove_node('comments'); // コメント
    $wp_admin_bar->remove_node('new-content'); // 新規投稿ボタン
    $wp_admin_bar->remove_menu('my-account'); // マイアカウント
    /* 管理バー右の部分 */
    $wp_admin_bar->remove_node('edit-profile'); // プロフィール編集
    $wp_admin_bar->remove_node('user-info'); // ユーザー
}
add_action('admin_bar_menu', 'remove_admin_bar_menu', 99);

// 管理バーのヘルプメニューを非表示にする
function my_admin_head()
{
    echo '<style type="text/css">#contextual-help-link-wrap{display:none;}</style>';
}
add_action('admin_head', 'my_admin_head');

// 管理バーにログアウトを追加
function add_new_item_in_admin_bar()
{
    global $wp_admin_bar;
    $wp_admin_bar->add_menu(array(
        'id' => 'new_item_in_admin_bar',
        'title' => __('ログアウト'),
        'href' => wp_logout_url()
    ));
}
add_action('wp_before_admin_bar_render', 'add_new_item_in_admin_bar');


// ダッシュボード画面の非表示
function remove_dashboard()
{
    remove_action('welcome_panel', 'wp_welcome_panel'); // ようこそ
    remove_meta_box('dashboard_right_now', 'dashboard', 'normal'); // 概要
    remove_meta_box('dashboard_quick_press', 'dashboard', 'side'); // クイックドラフト
    remove_meta_box('dashboard_primary', 'dashboard', 'side'); // WordPress イベントとニュース
    remove_meta_box('dashboard_secondary', 'dashboard', 'side'); // WordPress イベントとニュース
    remove_meta_box('dashboard_site_health', 'dashboard', 'normal'); // サイトヘルスステータス
    remove_meta_box('aioseo-seo-setup', 'dashboard', 'normal'); //All in one SEO（プラグイン）
    remove_meta_box('aioseo-overview', 'dashboard', 'normal'); //All in one SEO（プラグイン）
    remove_meta_box('aioseo-rss-feed', 'dashboard', 'normal'); //All in one SEO（プラグイン）

}
add_action('wp_dashboard_setup', 'remove_dashboard');

remove_action('welcome_panel', 'wp_welcome_panel'); // 「WordPress へようこそ !」を削除


//ダッシュボードのアクティビティにカスタム投稿の記事も表示
function my_dashboard_recent_posts_query_args($query_args)
{
    $query_args['post_type'] = array('post', 'page', 'events', 'info');
    if ($query_args['post_status'] === 'publish') {
        $query_args['posts_per_page'] = 10;
    }
    return $query_args;
}
add_filter('dashboard_recent_posts_query_args', 'my_dashboard_recent_posts_query_args', 10, 1);


// 「投稿」名称を変更
function change_post_menu_label()
{
    global $menu;
    global $submenu;
    $menu[5][0] = '記事';
    $submenu['edit.php'][5][0] = '一覧';
    $submenu['edit.php'][10][0] = '新規登録';
    //echo ”;
}
function change_post_object_label()
{
    global $wp_post_types;
    $labels = &$wp_post_types['post']->labels;
    $labels->name = '記事';
    $labels->singular_name = '記事';
    $labels->add_new_item = '新規登録';
    $labels->edit_item = '編集';
}
add_action('init', 'change_post_object_label');
add_action('admin_menu', 'change_post_menu_label');



/*
 * ブロックエディタに専用カテゴリー追加
*/
add_filter('block_categories_all', 'add_editor_block_categories_all', 10, 2);
function add_editor_block_categories_all($categories, $post)
{
    return array_merge(
        array(
            array(
                'slug' => 'original-blocks', //Javascriptのカテゴリーで使う
                'title' => 'オリジナルブロック', //ブロックリストに表示される
                'icon'  => 'dashicons-layout', //ブロックリストにアイコン表示
            ),
        ),
        $categories
    );
}

// 見出しをH3に
function change_default_gutenberg_heading_block_options()
{
    $block_type = WP_Block_Type_Registry::get_instance()->get_registered("core/heading");
    $block_type->attributes['level']['default'] = '3';
}
add_action('init', 'change_default_gutenberg_heading_block_options');


//カテゴリーIDを管理画面に表示
function add_cattag_columns($columns)
{
    $index = 3; // 列を追加する位置
    return array_merge(
        array_slice($columns, 0, $index),
        array('id' => 'ID'),
        array_slice($columns, $index)
    );
}
add_filter('manage_edit-category_columns', 'add_cattag_columns');

//新カラムにIDを表示
function custom_term_columns($string, $column_name, $cattag_id)
{
    if ('id' === $column_name) {
        echo $cattag_id;
    }
}
add_action('manage_category_custom_column', 'custom_term_columns', 10, 3);

//並び替えを可能にする
function sort_cattag_columns($columns)
{
    $columns['id'] = 'ID';
    return $columns;
}
add_filter('manage_edit-category_sortable_columns', 'sort_cattag_columns');

//記事一覧ページにカスタムフィールドを表示
function add_manage_my_columns($column_headers)
{
    global $post;
    if (get_post_type($post) == 'post' || get_post_type($post) == 'events') {
        $column_headers['pickup'] = 'PICKUP';
        $column_headers['prsetting'] = "PR";
    } elseif (get_post_type($post) == 'events') {
        $column_headers['recommendeventssetting'] = 'おすすめ';
    }

    return $column_headers;
}
function add_manage_posts_custom_column($column_name, $post_id)
{
    if ($column_name == 'pickup') {
        echo esc_attr(get_post_meta($post_id, 'pickup', true));
    }
    if ($column_name == 'prsetting') {
        echo esc_attr(get_post_meta($post_id, 'prsetting', true));
    }
    if ($column_name == 'recommendeventssetting') {
        echo esc_attr(get_post_meta($post_id, 'recommendeventssetting', true));
    }
}

add_filter('manage_posts_columns', 'add_manage_my_columns');
add_action('manage_posts_custom_column', 'add_manage_posts_custom_column', 10, 2);


//イベント記事一覧ページにカスタムフィールドを表示

// タイトル表示
add_filter('manage_events_posts_columns', 'add_manage_posts_columns');
function add_manage_posts_columns($columns)
{
    $columns['events-start'] = "イベント開催日";
    $columns['events-end'] = "イベント終了日";
    $columns['おすすめイベント'] = "おすすめ";
    return $columns;
}
// 項目表示
add_action('manage_events_posts_custom_column', 'manage_add_column', 10, 2);
function manage_add_column($column_name, $post_id)
{
    if ($column_name == 'events-cat') {
        echo get_the_term_list($post_id, 'events-cat', '', ', ');
    }
    if ($column_name == 'events-start') {
        echo esc_attr(get_post_meta($post_id, 'イベント開催日', true));
    }
    if ($column_name == 'events-end') {
        echo esc_attr(get_post_meta($post_id, 'イベント終了日', true));
    }
}
//表示順
function sort_custom_columns($columns)
{
    $columns = array(
        'cb'     => '<input type="checkbox" />',
        'title'  => 'タイトル',
        'events-cat' => 'カテゴリー',
        'events-start' => 'イベント開催日',
        'events-end' => 'イベント終了日',
        'recommendeventssetting' => 'おすすめ',
        'pickup' => 'PICKUP',
        'prsetting' => 'PR',
    );
    return $columns;
}
add_filter('manage_events_posts_columns', 'sort_custom_columns');


//住宅情報記事一覧ページにカスタムフィールドを表示
function add_manage_property_columns($column_headers)
{
    global $post;
    if (get_post_type($post) == 'property') {
        $column_headers['contracted'] = '成約済み';
    }
    return $column_headers;
}
function add_manage_property_column($column_name, $post_id)
{
    if ($column_name == 'contracted') {
        echo esc_attr(get_post_meta($post_id, 'contracted', true));
    }
}
add_filter('manage_posts_columns', 'add_manage_property_columns');
add_action('manage_posts_custom_column', 'add_manage_property_column', 10, 2);

//住宅情報記事一覧ページにカスタムタクソノミーを表示
function my_custom_column($columns)
{
    $columns['property-cat'] = 'カテゴリ';
    return $columns;
}
add_filter('manage_property_posts_columns', 'my_custom_column');

function my_custom_column_id($column_name, $id)
{
    $terms = get_the_terms($id, $column_name);
    if ($terms && !is_wp_error($terms)) {
        $menu_terms = array(); //変数名は任意
        foreach ($terms as $term) {
            $menu_terms[] = $term->name;
        }
        echo join(", ", $menu_terms);
    }
}
add_action('manage_property_posts_custom_column', 'my_custom_column_id', 10, 2);


//カスタム投稿タイプの記事一覧をカテゴリーで絞り込み
function add_post_taxonomy_restrict_filter()
{
    global $post_type;
    if ('property' == $post_type) {
?>
        <select name="property-cat">
            <option value="">カテゴリー指定なし</option>
            <?php
            $terms = get_terms('property-cat');
            foreach ($terms as $term) { ?>
                <option value="<?php echo $term->slug; ?>"><?php echo $term->name; ?></option>
            <?php } ?>
        </select>
    <?php
    } else if ('events' == $post_type) {
    ?>
        <select name="events-cat">
            <option value="">カテゴリー指定なし</option>
            <?php
            $terms = get_terms('events-cat');
            foreach ($terms as $term) { ?>
                <option value="<?php echo $term->slug; ?>"><?php echo $term->name; ?></option>
            <?php } ?>
        </select>
<?php
    }
}
add_action('restrict_manage_posts', 'add_post_taxonomy_restrict_filter');




// -----------------------管理画面カスタマイズここまで-----------------------//

// ---------------------------------表示設定---------------------------------//

//CDNのJqueryを使用
function change_jquery()
{
    if (!is_admin()) {
        wp_deregister_script('jquery');
        wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js', array(), '3.4.1');
    }
}
add_action('init', 'change_jquery');

// アイキャッチ画像を使用
add_theme_support('post-thumbnails');

//アイキャッチ画像のサイズを指定して切り抜きをする
set_post_thumbnail_size(680, 500, true);
add_image_size('writerthumb', 100, 100, true);
add_image_size('featurethumb', 680, 500, true);
add_image_size('sliderimg', 860, 532, true);


//アイキャッチ画像の不要タグ削除
add_filter('post_thumbnail_html', 'custom_attribute');
function custom_attribute($html)
{
    // width height を削除する
    $html = preg_replace('/(width|height)="\d*"\s/', '', $html);
    return $html;
}

// 不要タグ削除
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head');
remove_action('wp_head', 'feed_links_extra', 3);

//抜粋文のpタグ削除
remove_filter('the_excerpt', 'wpautop');

//メディアファイルの属性削除
add_filter('image_send_to_editor', 'remove_image_attribute', 10);

function remove_image_attribute($html)
{
    $html = preg_replace('/(width|height)="\d*"\s/', '', $html);
    $html = preg_replace('/class=[\'"]([^\'"]+)[\'"]/i', '', $html);
    $html = preg_replace('/title=[\'"]([^\'"]+)[\'"]/i', '', $html);
    $html = preg_replace('/alt=[\'"]([^\'"]+)[\'"]/i', '', $html);
    $html = preg_replace('/<a href=".+">/', '', $html);
    $html = preg_replace('/<\/a>/', '', $html);
    return $html;
}

add_filter('wp_calculate_image_sizes', '__return_false');
add_filter('wp_calculate_image_srcset', '__return_false');

//authorページにアクセスされたらホームにリダイレクト
function theme_slug_redirect_author_archive()
{
    if (is_author()) {
        wp_redirect(home_url());
        exit;
    }
}
add_action('template_redirect', 'theme_slug_redirect_author_archive');

//投稿画面内でテーマフォルダの画像を使用する際のショートコード
add_shortcode('tp', 'shortcode_tp');
function shortcode_tp($atts, $content = '')
{
    return get_template_directory_uri() . $content;
}

//投稿画面内でホームのリンクを使用する際のショートコード
function my_home_url($atts)
{
    return home_url();
}
add_shortcode('my_home_url', 'my_home_url');


//ショートコードを使ったphpファイルの呼び出し方法
function my_php_Include($params = array())
{
    extract(shortcode_atts(array('file' => 'default'), $params));
    ob_start();
    include(STYLESHEETPATH . "/$file.php");
    return ob_get_clean();
}
add_shortcode('my_php', 'my_php_Include');


//特定の固定ページを挿入するショートコード
function sc_page($atts)
{
    extract(shortcode_atts(array(
        "page_id" => '1'
    ), $atts));
    $content = get_page($page_id);
    $rtn = $content->post_content;
    return apply_filters('the_content', $rtn);
}
add_shortcode("mypage", "sc_page");

//アーカイブタイトルのカスタマイズ
add_filter('get_the_archive_title', function ($title) {
    if (is_archive()) {
        $title = get_the_date(_x('F Y', 'monthly archives date format'));
    }
    return $title;
});

/* 投稿アーカイブページの作成 */
function post_has_archive($args, $post_type)
{

    if ('post' == $post_type) {
        $args['rewrite'] = true;
        $args['has_archive'] = 'new';
    }
    return $args;
}
add_filter('register_post_type_args', 'post_has_archive', 10, 2);

//カスタムフィールドの値を検索対象に含める
function custom_search($search, $wp_query)
{
    global $wpdb;

    //サーチページ以外だったら終了
    if (!$wp_query->is_search)
        return $search;
    if (!isset($wp_query->query_vars))
        return $search;

    return $search;
}
add_filter('posts_search', 'custom_search', 10, 2);





// 検索条件が未入力時にsearch.phpにリダイレクトする
function set_redirect_template()
{
    if (isset($_GET['s']) && empty($_GET['s'])) {
        include(TEMPLATEPATH . '/index.php');
        exit;
    }
}
add_action('template_redirect', 'set_redirect_template');


// パスワード保護の記事を一覧から除外
function password_hide($query)
{
    if (!is_admin()) {
        if ($query->is_archive() || $query->is_category() || $query->is_tag() || $query->is_month() || $query->is_search() || $query->is_front_page()) {
            $query->set('has_password', false);
        }
    }
}
add_action('pre_get_posts', 'password_hide');


//pager
function the_pagination()
{
    global $wp_query;
    $bignum = 999999999;
    if ($wp_query->max_num_pages <= 1)
        return;
    echo '<div class="pager">';
    echo paginate_links(array(
        'base'         => str_replace($bignum, '%#%', esc_url(get_pagenum_link($bignum))),
        'format'       => '',
        'current'      => max(1, get_query_var('paged')),
        'total'        => $wp_query->max_num_pages,
        'prev_text'    => '&lsaquo;',
        'next_text'    => '&rsaquo;',
        'type'         => 'list',
        'end_size'     => 3,
        'mid_size'     => 3
    ));
    echo '</div>';
}

//親カテゴリーのテンプレートを子カテゴリーに適用

add_filter('category_template', 'my_category_template');

function my_category_template($template)
{
    $category = get_queried_object();
    if (
        $category->parent != 0 &&
        ($template == "" || strpos($template, "category.php") !== false)
    ) {
        $templates = array();
        while ($category->parent) {
            $category = get_category($category->parent);
            if (!isset($category->slug)) break;
            $templates[] = "category-{$category->slug}.php";
            $templates[] = "category-{$category->term_id}.php";
        }
        $templates[] = "category.php";
        $template = locate_template($templates);
    }
    return $template;
}

// --------------------------表示設定ここまで--------------------------//



// -----------------------カスタム投稿タイプ作成-----------------------//
// お知らせ_カスタム投稿タイプ
register_post_type(
    'info',
    array(
        'label' => 'お知らせ',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-info',
        'supports' => array('title', 'editor')
    )
);

// パーマリンク
add_filter('post_type_link', 'info_post_type_link', 1, 2);
function info_post_type_link($link, $post)
{
    if ('info' === $post->post_type) {
        return home_url('/info/' . $post->ID);
    } else {
        return $link;
    }
}
add_filter('rewrite_rules_array', 'info_rewrite_rules_array');
function info_rewrite_rules_array($rules)
{
    $new_rules = array('info/([0-9]+)/?$' => 'index.php?post_type=info&p=$matches[1]',);
    return $new_rules + $rules;
}


//お知らせここまで


// スライドショー_カスタム投稿タイプ
register_post_type(
    'slider',
    array(
        'label' => 'スライドショー',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => array('title')
    )
);

// パーマリンク
add_filter('post_type_link', 'slider_post_type_link', 1, 2);
function slider_post_type_link($link, $post)
{
    if ('slider' === $post->post_type) {
        return home_url('/slider/' . $post->ID);
    } else {
        return $link;
    }
}
add_filter('rewrite_rules_array', 'slider_rewrite_rules_array');
function slider_rewrite_rules_array($rules)
{
    $new_rules = array('slider/([0-9]+)/?$' => 'index.php?post_type=slider&p=$matches[1]',);
    return $new_rules + $rules;
}

//スライドショーここまで
//イベント情報
register_post_type(
    'events',
    array(
        'label' => 'イベント情報',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => array('title', 'editor', 'revisions', 'thumbnail')
    )
);

// パーマリンク
function events_post_type_link($post_type, $post_type_object)
{
    if ($post_type === 'events') {
        global $wp_rewrite;

        $rewrite_tag = '%eventsname%';

        $permastruct = $post_type . '/%' . 'events-cat' . '%/' . $rewrite_tag;

        add_rewrite_tag($rewrite_tag, '([^/]+)', "post_type={$post_type}&name=");    // スラッグにする場合

        add_permastruct($post_type, $permastruct, false);

        add_rewrite_rule("{$post_type}/?$", "index.php?post_type={$post_type}", 'top');
        add_rewrite_rule("{$post_type}/{$wp_rewrite->pagination_base}/([0-9]{1,})/?$", "index.php?post_type={$post_type}" . '&paged=$matches[1]', 'top');

        add_rewrite_rule("{$post_type}/([^/]+)/((?!({$wp_rewrite->pagination_base}))[^/]+)/([0-9]{1,})/?$", "index.php?post_type={$post_type}&name=" . '$matches[2]&page=$matches[4]', 'top');    // スラッグにする場合
    }
}
add_action('registered_post_type', 'events_post_type_link', 10, 2);



//カスタムタクソノミー1
register_taxonomy(
    'events-cat',
    'events',
    array(
        'hierarchical' => true,
        'update_count_callback' => '_update_post_term_count',
        'label' => 'イベントカテゴリー',
        'singular_label' => 'イベントカテゴリー',
        'public' => true,
        'show_in_rest' => true,
        'show_ui' => true
    )
);
//イベント情報ここまで

//バナー
register_post_type(
    'bn',
    array(
        'label' => 'リンクバナー',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-admin-links',
        'supports' => array('title')
    )
);

// パーマリンク
add_filter('post_type_link', 'bn_post_type_link', 1, 2);
function bn_post_type_link($link, $post)
{
    if ('bn' === $post->post_type) {
        return home_url('/bn/' . $post->ID);
    } else {
        return $link;
    }
}
add_filter('rewrite_rules_array', 'bn_rewrite_rules_array');
function bn_rewrite_rules_array($rules)
{
    $new_rules = array('bn/([0-9]+)/?$' => 'index.php?post_type=bn&p=$matches[1]',);
    return $new_rules + $rules;
}

//バナーここまで

// 注目タグ_カスタム投稿タイプ
register_post_type(
    'tags',
    array(
        'label' => '注目タグ',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-tag',
        'supports' => array('title')
    )
);

// パーマリンク
add_filter('post_type_link', 'tags_post_type_link', 1, 2);
function tags_post_type_link($link, $post)
{
    if ('tags' === $post->post_type) {
        return home_url('/tags/' . $post->ID);
    } else {
        return $link;
    }
}
add_filter('rewrite_rules_array', 'tags_rewrite_rules_array');
function tags_rewrite_rules_array($rules)
{
    $new_rules = array('tags/([0-9]+)/?$' => 'index.php?post_type=tags&p=$matches[1]',);
    return $new_rules + $rules;
}


//注目タグここまで



// 雑誌情報_カスタム投稿タイプ
register_post_type(
    'magazine',
    array(
        'label' => '雑誌情報',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-book',
        'supports' => array('title')
    )
);

// パーマリンク
add_filter('post_type_link', 'magazine_post_type_link', 1, 2);
function magazine_post_type_link($link, $post)
{
    if ('magazine' === $post->post_type) {
        return home_url('/magazine/' . $post->ID);
    } else {
        return $link;
    }
}
add_filter('rewrite_rules_array', 'magazine_rewrite_rules_array');
function magazine_rewrite_rules_array($rules)
{
    $new_rules = array('magazine/([0-9]+)/?$' => 'index.php?post_type=magazine&p=$matches[1]',);
    return $new_rules + $rules;
}


//雑誌情報ここまで

//物件情報ここから
register_post_type(
    'property',
    array(
        'label' => '物件情報',
        'hierarchical' => false,
        'public' => true,
        'show_ui' => true,
        'query_var' => false,
        'has_archive' => true,
        'show_in_rest'  => true,
        'menu_icon' => 'dashicons-building',
        'supports' => array('title', 'revisions')
    )
);

// パーマリンク
add_filter('post_type_link', 'property_post_type_link', 1, 2);
function property_post_type_link($link, $post)
{
    if ('property' === $post->post_type) {
        return home_url('/property/' . $post->ID);
    } else {
        return $link;
    }
}
add_filter('rewrite_rules_array', 'property_rewrite_rules_array');
function property_rewrite_rules_array($rules)
{
    $new_rules = array('property/([0-9]+)/?$' => 'index.php?post_type=property&p=$matches[1]',);
    return $new_rules + $rules;
}

//物件情報タクソノミー
register_taxonomy(
    'property-cat',
    'property',
    array(
        'hierarchical' => true,
        'update_count_callback' => '_update_post_term_count',
        'label' => 'カテゴリー',
        'singular_label' => 'カテゴリー',
        'public' => true,
        'show_in_rest' => true,
        'show_ui' => true
    )
);
//物件情報ここまで


// -----------------------カスタム投稿タイプ作成ここまで-----------------------//



// -----------------------カスタムフィールドここから----------------------//



//イベント概要
function event_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'events' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-event', 'イベント概要');

        $fields  = array(
            array(
                'name'  => 'eventtitle',
                'label' => 'イベント名',
                'type'  => 'text',
            ),
            array(
                'name'  => 'イベント開催日',
                'label' => 'イベント開催日',
                'type'  => 'datepicker',
                'date_format'  => 'yy/mm/dd',
                'max_date'    => '+100y',
                'min_date'    => '-100y',
                'notes' => '必ずご入力ください。サイト上には表示されません。',
            ),
            array(
                'name'  => 'イベント終了日',
                'label' => 'イベント終了日',
                'type'  => 'datepicker',
                'date_format'  => 'yy/mm/dd',
                'notes' => '必ずご入力ください。サイト上には表示されません。',
            ),
            array(
                'name'  => '開催日時',
                'label' => '開催日（ページ表示用）',
                'type'  => 'textarea',
                'notes' => 'サイト上に表示するテキストをご入力ください', //説明文
            ),
            array(
                'name'  => '場所',
                'label' => '場所',
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'イベント駐車場',
                'label' => '駐車場',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '料金',
                'label' => '料金',
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'eventlink',
                'label' => 'HP',
                'type'  => 'text',
            ),
            array(
                'name'  => '問い合わせ',
                'label' => 'お問い合わせ',
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'イベントTEL',
                'label' => '電話番号',
                'type'  => 'text',
            ),
            array(
                'name'  => 'eventmap',
                'label' => 'Map',
                'type'  => 'textarea',
                'notes' => 'Google mapの埋め込みコードを入力してください', //説明文
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-event-about', false, $fields);

        $fields  = array(
            array(
                'name'  => 'イベントカスタム項目',
                'label' => '項目',
                'type'  => 'text',
                'notes' => '任意の項目をご記入ください', //説明文
            ),
            array(
                'name'  => 'イベントカスタム内容',
                'label' => '内容',
                'type'  => 'textarea',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-event-custom', true, $fields);

        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'event_cf_register_fields', 10, 4);



//スライド画像
function slider_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'slider' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-slider', 'スライド画像');

        $fields  = array(
            array(
                'name'  => 'slider_img',
                'label' => 'スライド画像',
                'type'  => 'image',
                'notes' => '横860px以上、縦532px以上の画像をアップロードしてください。', //説明文
                'size' => 'thumbnail' // プレビューサイズ
            ),
            array(
                'name'  => 'slidelink',
                'label' => 'リンク先',
                'notes' => '画像にリンクをつける場合URLを入力してください', //説明文
                'type'  => 'text',
            ),
            array(
                'name'  => 'slidetxt',
                'label' => 'キャプション',
                'notes' => '画像上のキャプションを入力してください', //説明文
                'type'  => 'textarea',
                'rows'  => 2,
            ),
            array(
                'name'  => 'slidetxtposition',
                'label' => 'キャプション位置',
                'notes' => 'キャプション表示位置を設定してください', //説明文
                'type'  => 'radio',
                'choices'         => array(
                    'leftlower'     => '左下',
                    'rightlower'   => '右下',
                    'leftupper'   => '左上',
                    'rightupper'  => '右上',
                ),
                'default'    => 'leftlower',
            ),
            array(
                'name'  => 'slidetarget',
                'label' => 'リンクの開き方',
                'notes' => '別タブで開くか、同じタブで開くかを選択できます。', //説明文
                'type'  => 'radio',
                'choices'         => array(
                    '_blank'     => '別タブで開く',
                    '_top'   => '同じタブで開く',
                ),
                'default'    => '_blank',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-custom', false, $fields);



        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'slider_cf_register_fields', 10, 4);


//リンクバナー
function linkbnimg_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'bn' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-linkbnimg', 'リンクバナー画像');

        $fields  = array(
            array(
                'name'  => 'linkbnimg',
                'label' => '画像',
                'type'  => 'image',
                'notes' => '画像をアップロードしてください', //説明文
                'size' => 'thumbnail' // プレビューサイズ
            ),
            array(
                'name'  => 'linkbnurl',
                'label' => 'リンク先URL',
                'notes' => 'リンク先URLを入力してください', //説明文
                'type'  => 'text',
            ),
            array(
                'name'  => 'linkbntarget',
                'label' => 'リンクの開き方',
                'notes' => '別タブで開くか、同じタブで開くかを選択できます。', //説明文
                'type'  => 'radio',
                'choices'         => array(
                    '_blank'     => '別タブで開く',
                    '_top'   => '同じタブで開く',
                ),
                'default'    => '_blank',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-custom', false, $fields);


        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'linkbnimg_cf_register_fields', 10, 4);


//PICKUP設定
function pickup_cf_register_fields($settings, $type, $id, $meta_type)
{
    if ($type == 'events' || $type == 'post') {
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-pickup', 'PICKUP表示設定');
        $fields  = array(
            array(
                'type'    => 'check',
                'name'    => 'pickup',
                'label'    => 'PICKUP表示設定',
                'choices'    => array(
                    'pickup'     => 'PICKUPに表示',
                ),
                'check_direction' => 'vertical',
                'instruction'     => 'PICKUPに表示する場合はチェックを入れてください',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-pickup-custom', false, $fields);
        $settings[] = $setting;
    }
    return $settings;
}

add_filter('smart-cf-register-fields', 'pickup_cf_register_fields', 10, 4);


//PR設定
function pr_cf_register_fields($settings, $type, $id, $meta_type)
{
    if ($type == 'events' || $type == 'post') {
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-pr', 'PR表示設定');
        $fields  = array(
            array(
                'type'    => 'check',
                'name'    => 'prsetting',
                'label'    => 'PR表示設定',
                'choices'    => array(
                    'pr'     => 'PRアイコンを表示',
                ),
                'check_direction' => 'vertical',
                'instruction'     => 'PR記事の場合はチェックを入れてください',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-pr-custom', false, $fields);
        $settings[] = $setting;
    }
    return $settings;
}

add_filter('smart-cf-register-fields', 'pr_cf_register_fields', 10, 4);


//おすすめイベント
function recommendevents_cf_register_fields($settings, $type, $id, $meta_type)
{
    if ($type == 'events') {
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-recommendevents', 'おすすめ表示設定');
        $fields  = array(
            array(
                'type'    => 'check',
                'name'    => 'recommendeventssetting',
                'label'    => 'おすすめ表示設定',
                'choices'    => array(
                    'おすすめイベント'     => 'おすすめイベント',
                ),
                'instruction'     => 'おすすめイベントの場合はチェックを入れてください',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-recommendevents-custom', false, $fields);
        $settings[] = $setting;
    }
    return $settings;
}

add_filter('smart-cf-register-fields', 'recommendevents_cf_register_fields', 10, 4);


//注目タグ設定
function tagcloud_cf_register_fields($settings, $type, $id, $meta_type)
{
    if ('post' == $meta_type && 'tags' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-tagcloud', '注目タグ設定');
        $fields  = array(
            array(
                'type'      => 'taxonomy',                       // タイプ
                'name'      => 'mytagcloud',                         // 名前
                'taxonomy' => array('category'),   // 表示するタクソノミー
                'label'     => '注目タグ',               // ラベル
                'notes'     => '表示するカテゴリーにチェックを入れてください',        // 注記
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-tagcloud-custom', false, $fields);
        $settings[] = $setting;
    }
    return $settings;
}

add_filter('smart-cf-register-fields', 'tagcloud_cf_register_fields', 10, 4);


//雑誌情報
function magazine_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'magazine' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-magazine', '雑誌情報');

        $fields  = array(
            array(
                'name'  => 'magazineimg',
                'label' => '表紙画像',
                'type'  => 'image',
                'notes' => '画像をアップロードしてください', //説明文
                'size' => 'thumbnail' // プレビューサイズ
            ),
            array(
                'name'  => 'magazinetxt',
                'label' => '概要',
                'notes' => '概要文を入力してください', //説明文
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'magazinedate',
                'label' => '発売日',
                'notes' => '発売日を入力してください（例：1.25）', //説明文
                'type'  => 'text',
            ),
            array(
                'name'  => 'magazinelink',
                'label' => 'リンク先URL',
                'notes' => 'コーポレートサイトのリンク先URLを入力してください', //説明文
                'type'  => 'text',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-custom', false, $fields);


        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'magazine_cf_register_fields', 10, 4);



//物件情報（写真）
function property_img_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-img', '物件情報写真');

        $fields  = array(
            array(
                'name'  => '物件情報画像',
                'label' => '画像',
                'type'  => 'image',
                'notes' => '画像をアップロードしてください', //説明文
                'size' => 'thumbnail' // プレビューサイズ
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-propertyimg', true, $fields);


        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_img_register_fields', 10, 4);




//物件情報（成約済みチェック）
function property_contracted_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-contracted', '成約済みチェック');

        $fields  = array(

            array(
                'type'    => 'check',
                'name'    => 'contracted',
                'label'    => '成約済み',
                'choices'    => array(
                    '成約済み'     => '成約済み',
                ),
                'check_direction' => 'vertical',
                'instruction'     => '成約済みの場合はチェックを入れてください',
            ),

        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-contracted', false, $fields);


        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_contracted_register_fields', 10, 4);



//物件情報（賃貸）
function property_chintai_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-chintai', '物件情報（賃貸）');


        $fields  = array(

            array(
                'name'  => '賃貸場所',
                'label' => '場所',
                'type'  => 'text',
                'notes' => '例）秋田市大町1丁目', //説明文
            ),
            array(
                'name'  => '賃貸アクセス',
                'label' => 'アクセス',
                'type'  => 'text',
                'notes' => '例）ＪＲ奥羽本線秋田駅まで徒歩10分', //説明文
            ),
            array(
                'name'  => '賃貸情報説明文',
                'label' => '説明文',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '賃料',
                'label' => '賃料',
                'type'  => 'text',
                'notes' => '※必ず入力してください', //説明文
            ),
            array(
                'name'  => '賃貸間取り',
                'label' => '間取り',
                'type'  => 'text',
            ),
            array(
                'name'  => '共益費',
                'label' => '共益費',
                'type'  => 'text',
            ),
            array(
                'name'  => '駐車料',
                'label' => '駐車場',
                'type'  => 'text',
            ),
            array(
                'name'  => '敷金',
                'label' => '敷金',
                'type'  => 'text',
            ),
            array(
                'name'  => '礼金',
                'label' => '礼金',
                'type'  => 'text',
            ),
            array(
                'name'  => '賃貸築年月',
                'label' => '築年月',
                'type'  => 'text',
            ),
            array(
                'name'  => '賃貸専有面積',
                'label' => '専有面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '賃貸建物構造',
                'label' => '建物構造',
                'type'  => 'text',
            ),
            array(
                'name'  => '賃貸部屋番号',
                'label' => '管理番号',
                'type'  => 'text',
            ),
            array(
                'name'  => '賃貸設備',
                'label' => '設備',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '入居可能時期',
                'label' => '入居可能時期',
                'type'  => 'text',
            ),
            array(
                'name'  => '賃貸取引形態',
                'label' => '取引態様',
                'type'  => 'text',
            ),
            array(
                'name'  => 'お問い合わせ店舗',
                'label' => 'お問い合わせ店舗',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '賃貸リンク',
                'label' => 'リンク',
                'type'  => 'text',
                'notes' => '詳細リンクURLをご入力ください', //説明文
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-chintai-about', false, $fields);

        $fields  = array(
            array(
                'name'  => '賃貸情報カスタム項目',
                'label' => 'その他項目',
                'type'  => 'text',
                'notes' => '任意の項目をご記入ください', //説明文
            ),
            array(
                'name'  => '賃貸情報カスタム内容',
                'label' => 'その他内容',
                'type'  => 'textarea',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-chintai-custom', true, $fields);

        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_chintai_cf_register_fields', 10, 4);



//物件情報（土地）
function property_land_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-land', '物件情報（土地）');

        $fields  = array(
            array(
                'name'  => '土地価格',
                'label' => '価格',
                'type'  => 'text',
                'notes' => '※必ず入力してください', //説明文
            ),
            array(
                'name'  => '坪単価',
                'label' => '坪単価',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地面積',
                'label' => '土地面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地物件種別',
                'label' => '物件種別',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地場所',
                'label' => '所在地',
                'type'  => 'text',
                'notes' => '例）秋田市大町1丁目', //説明文
            ),
            array(
                'name'  => '土地アクセス',
                'label' => '交通情報',
                'type'  => 'text',
                'notes' => '例）ＪＲ奥羽本線秋田駅まで徒歩10分', //説明文
            ),
            array(
                'name'  => '土地説明文',
                'label' => '説明文',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '土地権利',
                'label' => '土地権利',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地地目',
                'label' => '地目',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地現況',
                'label' => '現況',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地接道',
                'label' => '接道状況',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地私道負担面積',
                'label' => '私道負担面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地都市計画',
                'label' => '都市計画',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地用途地域',
                'label' => '用途地域',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地建ぺい率',
                'label' => '建ぺい率',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地容積率',
                'label' => '容積率',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地セットバック',
                'label' => 'セットバック',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地国土法',
                'label' => '国土法',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地法令上の制限',
                'label' => '法令上の制限',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地引渡時期',
                'label' => '引渡時期',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地引渡条件',
                'label' => '引渡条件',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地小学校区',
                'label' => '小学校区',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地中学校区',
                'label' => '中学校区',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地備考',
                'label' => '備考',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '土地取引態様',
                'label' => '取引態様',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地仲介手数料',
                'label' => '仲介手数料',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地情報更新日',
                'label' => '情報更新日',
                'type'  => 'text',
            ),
            array(
                'name'  => '土地リンク',
                'label' => 'リンク',
                'type'  => 'text',
                'notes' => '詳細リンクURLをご入力ください', //説明文
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-land-about', false, $fields);

        $fields  = array(
            array(
                'name'  => '土地カスタム項目',
                'label' => 'その他項目',
                'type'  => 'text',
                'notes' => '任意の項目をご記入ください', //説明文
            ),
            array(
                'name'  => '土地カスタム内容',
                'label' => 'その他内容',
                'type'  => 'textarea',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-land-custom', true, $fields);

        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_land_cf_register_fields', 10, 4);


//物件情報（中古住宅）
function property_oldhouse_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-oldhouse', '物件情報（中古住宅）');

        $fields  = array(
            array(
                'name'  => '中古住宅価格',
                'label' => '価格',
                'type'  => 'text',
                'notes' => '※必ず入力してください', //説明文
            ),
            array(
                'name'  => '中古住宅間取',
                'label' => '間取',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅面積',
                'label' => '延べ床面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅物件種別',
                'label' => '物件種別',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅場所',
                'label' => '所在地',
                'type'  => 'text',
                'notes' => '例）秋田市大町1丁目', //説明文
            ),
            array(
                'name'  => '中古住宅アクセス',
                'label' => '交通情報',
                'type'  => 'text',
                'notes' => '例）ＪＲ奥羽本線秋田駅まで徒歩10分', //説明文
            ),
            array(
                'name'  => '中古住宅説明文',
                'label' => '説明文',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '中古住宅土地面積',
                'label' => '土地面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅土地権利',
                'label' => '土地権利',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅地目',
                'label' => '地目',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅接道',
                'label' => '接道状況',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅私道負担面積',
                'label' => '私道負担面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅都市計画',
                'label' => '都市計画',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅用途地域',
                'label' => '用途地域',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅建ぺい率',
                'label' => '建ぺい率',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅容積率',
                'label' => '容積率',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅セットバック',
                'label' => 'セットバック',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅国土法',
                'label' => '国土法',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅法令上の制限',
                'label' => '法令上の制限',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅建物構造',
                'label' => '建物構造',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅建物階数',
                'label' => '建物階数',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅築年月',
                'label' => '築年月',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅駐車場',
                'label' => '駐車場',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅駐車台数',
                'label' => '駐車台数',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅駐車場備考',
                'label' => '駐車場備考',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅現況',
                'label' => '現況',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅引渡時期',
                'label' => '引渡時期',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅引渡条件',
                'label' => '引渡条件',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅小学校区',
                'label' => '小学校区',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅中学校区',
                'label' => '中学校区',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅備考',
                'label' => '備考',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '中古住宅取引態様',
                'label' => '取引態様',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅仲介手数料',
                'label' => '仲介手数料',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅情報更新日',
                'label' => '情報更新日',
                'type'  => 'text',
            ),
            array(
                'name'  => '中古住宅リンク',
                'label' => 'リンク',
                'type'  => 'text',
                'notes' => '詳細リンクURLをご入力ください', //説明文
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-oldhouse-about', false, $fields);

        $fields  = array(
            array(
                'name'  => '中古住宅カスタム項目',
                'label' => 'その他項目',
                'type'  => 'text',
                'notes' => '任意の項目をご記入ください', //説明文
            ),
            array(
                'name'  => '中古住宅カスタム内容',
                'label' => 'その他内容',
                'type'  => 'textarea',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-oldhouse-custom', true, $fields);

        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_oldhouse_cf_register_fields', 10, 4);



//物件情報（マンション）
function property_mansion_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-mansion', '物件情報（マンション）');

        $fields  = array(
            array(
                'name'  => 'マンション価格',
                'label' => '価格',
                'type'  => 'text',
                'notes' => '※必ず入力してください', //説明文
            ),
            array(
                'name'  => 'マンション管理費',
                'label' => '管理費',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション修繕積立金',
                'label' => '修繕積立金',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション間取',
                'label' => '間取',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション面積',
                'label' => '専有面積',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション物件種別',
                'label' => '物件種別',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション場所',
                'label' => '所在地',
                'type'  => 'text',
                'notes' => '例）秋田市大町1丁目', //説明文
            ),
            array(
                'name'  => 'マンションアクセス',
                'label' => '交通情報',
                'type'  => 'text',
                'notes' => '例）ＪＲ奥羽本線秋田駅まで徒歩10分', //説明文
            ),
            array(
                'name'  => 'マンション説明文',
                'label' => '説明文',
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'マンション物件名',
                'label' => '物件名',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション所在階数',
                'label' => '所在階数',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション建物構造',
                'label' => '建物構造',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション建物階数',
                'label' => '建物階数',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション築年月',
                'label' => '築年月',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンションバルコニー面積',
                'label' => 'バルコニー面積',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション現況',
                'label' => '現況',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション駐車場',
                'label' => '駐車場',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション駐車料',
                'label' => '駐車料',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション駐車場備考',
                'label' => '駐車場備考',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション管理会社',
                'label' => '管理会社',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション管理形態',
                'label' => '管理形態',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション都市計画',
                'label' => '都市計画',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション用途地域',
                'label' => '用途地域',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション法令上の制限',
                'label' => '法令上の制限',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション引渡時期',
                'label' => '引渡時期',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション引渡条件',
                'label' => '引渡条件',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション小学校区',
                'label' => '小学校区',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション中学校区',
                'label' => '中学校区',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション設備',
                'label' => '設備',
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'マンション備考',
                'label' => '備考',
                'type'  => 'textarea',
            ),
            array(
                'name'  => 'マンション取引態様',
                'label' => '取引態様',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション仲介手数料',
                'label' => '仲介手数料',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンション情報更新日',
                'label' => '情報更新日',
                'type'  => 'text',
            ),
            array(
                'name'  => 'マンションリンク',
                'label' => 'リンク',
                'type'  => 'text',
                'notes' => '詳細リンクURLをご入力ください', //説明文
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-mansion-about', false, $fields);

        $fields  = array(
            array(
                'name'  => 'マンションカスタム項目',
                'label' => 'その他項目',
                'type'  => 'text',
                'notes' => '任意の項目をご記入ください', //説明文
            ),
            array(
                'name'  => 'マンションカスタム内容',
                'label' => 'その他内容',
                'type'  => 'textarea',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-mansion-custom', true, $fields);

        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_mansion_cf_register_fields', 10, 4);


//物件情報（収益物件）
function property_profitable_cf_register_fields($settings, $type, $id, $meta_type)
{

    if ('post' == $meta_type && 'property' == $type) { //カスタム投稿のみに表示
        // SCF::add_setting( 'ユニークなID', 'メタボックスのタイトル' );
        $setting = SCF::add_setting('scf-property-profitable', '物件情報（収益物件）');

        $fields  = array(
            array(
                'name'  => '収益物件価格',
                'label' => '価格',
                'type'  => 'text',
                'notes' => '※必ず入力してください', //説明文
            ),
            array(
                'name'  => '収益物件現況利回り',
                'label' => '現況利回り',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件間取',
                'label' => '間取り／間取り内訳',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件面積',
                'label' => '専有面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件物件種別',
                'label' => '物件種別',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件築年月',
                'label' => '築年月',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件場所',
                'label' => '所在地',
                'type'  => 'text',
                'notes' => '例）秋田市大町1丁目', //説明文
            ),
            array(
                'name'  => '収益物件アクセス',
                'label' => '交通情報',
                'type'  => 'text',
                'notes' => '例）ＪＲ奥羽本線秋田駅まで徒歩10分', //説明文
            ),
            array(
                'name'  => '収益物件説明文',
                'label' => '説明文',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '収益物件土地面積',
                'label' => '土地面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件土地権利',
                'label' => '土地権利',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件地目',
                'label' => '地目',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件接道状況',
                'label' => '接道状況',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件私道負担面積',
                'label' => '私道負担面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件都市計画',
                'label' => '都市計画',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件用途地域',
                'label' => '用途地域',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件国土法',
                'label' => '国土法',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件法令上の制限',
                'label' => '法令上の制限',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件建ぺい率',
                'label' => '建ぺい率',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件容積率',
                'label' => '容積率',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件セットバック',
                'label' => 'セットバック',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件建物構造',
                'label' => '建物構造',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件建物階数',
                'label' => '建物階数',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件延べ床面積',
                'label' => '延べ床面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件バルコニー面積',
                'label' => 'バルコニー面積',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件駐車台数',
                'label' => '駐車台数',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件駐車料',
                'label' => '駐車料',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件駐車場備考',
                'label' => '駐車場備考',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件現況',
                'label' => '現況',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件引渡時期',
                'label' => '引渡時期',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件引渡条件',
                'label' => '引渡条件',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件満室時利回り',
                'label' => '満室時利回り',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件備考',
                'label' => '備考',
                'type'  => 'textarea',
            ),
            array(
                'name'  => '収益物件取引態様',
                'label' => '取引態様',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件仲介手数料',
                'label' => '仲介手数料',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件情報更新日',
                'label' => '情報更新日',
                'type'  => 'text',
            ),
            array(
                'name'  => '収益物件リンク',
                'label' => 'リンク',
                'type'  => 'text',
                'notes' => '詳細リンクURLをご入力ください', //説明文
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-profitable-about', false, $fields);

        $fields  = array(
            array(
                'name'  => '収益物件カスタム項目',
                'label' => 'その他項目',
                'type'  => 'text',
                'notes' => '任意の項目をご記入ください', //説明文
            ),
            array(
                'name'  => '収益物件カスタム内容',
                'label' => 'その他内容',
                'type'  => 'textarea',
            ),
        );
        // $setting->add_group( 'ユニークなID', 繰り返し可能か, カスタムフィールドの配列 );
        $setting->add_group('scf-property-profitable-custom', true, $fields);

        $settings[] = $setting;
    }

    return $settings;
}

add_filter('smart-cf-register-fields', 'property_profitable_cf_register_fields', 10, 4);





// -----------------------カスタムフィールドここまで----------------------//



// -----------------------カスタム投稿タイプの検索----------------------//
//カスタム投稿タイプの検索

function search_exclude_custom_post_type($query)
{
    if ($query->is_search() && $query->is_main_query() && ! is_admin()) {
        $query->set('post_type', array('post', 'page', 'events'));
    }
}
add_filter('pre_get_posts', 'search_exclude_custom_post_type');




// -----------------------カスタム投稿タイプの検索----------------------//


// -----------------------イベントアーカイブここから----------------------//
//カスタムフィールドの値で月別アーカイブ
function my_get_month_archives($args = '')
{

    global $wpdb, $wp_locale;

    $defaults = array(
        'date_field' => 'イベント開催日', //カスタムフィールドのフィールド名を記述
        'format' => 'html',
        'echo' => true,
        'limit' => '',
        'before' => '',
        'after' => '',
        'show_post_count' => true,
    );

    $r = wp_parse_args($args, $defaults);
    extract($r, EXTR_SKIP);

    if ('' != $limit) {
        $limit = absint($limit);
        $limit = ' LIMIT ' . $limit;
    }

    $field  = 'meta_value';
    $select = "SELECT SUBSTRING($field,1,4) AS `year`, SUBSTRING($field,6,2) AS `month`, count(ID) AS posts";
    $where  = "WHERE post_type = 'events' AND post_status = 'publish'";
    $where .= $wpdb->prepare(' AND meta_key = %s', $date_field);
    $join   = " INNER JOIN $wpdb->postmeta AS m ON post_id = ID";

    $where  = apply_filters('getarchives_where', $where, $r);
    $join   = apply_filters('getarchives_join', $join, $r);

    $output = '';
    $query = "$select FROM $wpdb->posts AS p $join $where GROUP BY SUBSTRING($field,1,4), SUBSTRING($field,6,2) ORDER BY $field DESC $limit";
    $key = md5($query);
    $cache = wp_cache_get('my_get_month_archives', 'general');
    if (!isset($cache[$key])) {
        $arcresults = $wpdb->get_results($query);
        $cache[$key] = $arcresults;
        wp_cache_set('my_get_month_archives', $cache, 'general');
    } else {
        $arcresults = $cache[$key];
    }
    if ($arcresults) {
        $afterafter = $after;
        foreach ((array) $arcresults as $arcresult) {
            $url = add_query_arg(array('meta_key' => $date_field), get_month_link($arcresult->year, $arcresult->month));
            $text = sprintf('%d', $arcresult->year) . '年' . sprintf('%d', $arcresult->month) . '月';
            $output .= '<option value="' . $url . '">' . $text . '</option>';
        }
    }
    if ($echo)
        echo $output;
    else
        return $output;
}

//アーカイブページの出力調整
add_action('init', 'my_init');
function my_init()
{
    global $wp;
    $wp->add_query_var('meta_key');
}
function change_sort_order($query)
{
    if (is_admin() || ! $query->is_main_query()) {
        return;
    }

    if ($query->is_month()) {
        $meta_query = array(
            array(
                'key'     => $query->get('meta_key'),
                'value'   => $query->get('year') . '/' . sprintf('%02d', $query->get('monthnum')),
                'compare' => 'LIKE'
            ),
        );
        $thisyear = get_query_var('year');
        $thismon = get_query_var('monthnum');
        $query->set('year', '');
        $query->set('monthnum', '');
        $query->set('thisyear', $thisyear);
        $query->set('thismon', $thismon);
        $query->set('meta_query', $meta_query);
        $query->set('orderby', 'meta_value');
        $query->set('meta_key', 'イベント開催日');
        $query->set('post_type', 'events');
    }
}
add_action('pre_get_posts', 'change_sort_order');

// -----------------------イベントアーカイブここまで----------------------//


// -----------------------ブログカード作成ここから----------------------//
/**
 * Generates excerpts for Blog Card from content.
 *
 * @param WP_Post $post Post object.
 * @return string The excerpt.
 */
function get_excerpt_for_blog_card($post)
{
    $excerpt = trim($post->post_excerpt);
    if (! $excerpt) {
        $excerpt = apply_filters('the_content', strip_shortcodes($post->post_content));
        $excerpt = str_replace(']]>', ']]&gt;', $excerpt);
    }
    $excerpt = wp_trim_words($excerpt, 150, ' &hellip;');
    return $excerpt;
}

/**
 * Generates Blog Card HTML.
 *
 * @param int $post_id The post ID.
 * @param string|array $size Optional. Image size to use. Accepts any valid image size, or an array of width and height values in pixels (in that order). Default array( 150, 150 ).
 * @return string Blog Card HTML.
 */
function get_blog_card($post_id, $size = array(150, 150))
{
    $html = '';

    $post_query = new WP_Query(array(
        'p' => $post_id,
        'post_type' => 'any',
        'posts_per_page' => 1,
    ));
    if ($post_query->have_posts()) {
        while ($post_query->have_posts()) {
            $post_query->the_post();

            $permalink = get_permalink();

            $html .= '<div class="blog-card">';
            $html .= '<div class="blog-card-header"><a href="' .  $permalink . '">' . get_the_title() . '</a></div>';
            $html .= '<div class="blog-card-content">';
            $html .= (has_post_thumbnail() ? '<div class="blog-card-thumbnail"><a href="' . $permalink . '">' . get_the_post_thumbnail(null, $size) . '</a></div>' : '');
            $html .= '<div class="blog-card-excerpt">' . get_excerpt_for_blog_card($post_query->post) . '<span class="blog-card-more"><a href="' . $permalink . '">' . __('続きを読む') . '</a></span></div>';
            $html .= '</div>';
            $html .= '</div>';
        }
        wp_reset_postdata();
    }

    return $html;
}

/**
 * embed_oembed_html wraps the filter.
 */
function blog_card_site_oembed_html($html, $url)
{
    $post_id = url_to_postid($url);
    if ($post_id && ! is_admin()) {
        $html = get_blog_card($post_id);
    }
    return $html;
}

add_filter('embed_oembed_html', 'blog_card_site_oembed_html', 100, 2);


// -----------------------ブログカード作成ここまで-----------------------//


// Public Post Previewプラグイン 有効期限の設定
add_filter('ppp_nonce_life', 'my_nonce_life');
function my_nonce_life()
{
    return 60 * 60 * 24 * 365; // 365 days（秒 x 分 x 時 x 日）
}



// -----------------------カスタムフィールドを検索条件に含む-----------------------//
function custom_field_search($search, $query)
{
    // キーワードがなくても検索ページを表示させる
    if (isset($wp_query->query['s']))
        $wp_query->is_search = TRUE;

    // 検索ページ以外はカスタマイズしない
    if (!$query->is_search)
        return;

    // 完全一致検索（areaが入力されたら検索）
    foreach (['area'] as $_key) {
        if (!empty($_REQUEST[$_key])) {
            $search .= " AND wp_postmeta.meta_key = '$_key'";
        }
    }

    return $search;
}
add_filter('posts_search', 'custom_field_search', 10, 2);

// フォームからカスタムフィールドが渡された場合、joinに wp_postmeta を追加
function custom_search_join($join)
{
    foreach (['area'] as $_key) {
        if (!empty($_REQUEST[$_key])) {
            $join .= 'INNER JOIN wp_postmeta ON (wp_posts.ID = wp_postmeta.post_id)';
            break;
        }
    }

    return $join;
}
add_filter('posts_join', 'custom_search_join');

/**
 * MW WP Form：写真アップロード制限（10MB / jpg,jpeg,png）
 * エラー文言を「拡張子」と「サイズ」で出し分ける（致命的エラー回避版）
 */
function my_mwform_validation_rules($Validation)
{

    $field_name = '写真';
    if (empty($_FILES)) return $Validation;

    // fileフィールドが1つ前提で、必ず拾う
    $file = reset($_FILES);
    if (empty($file['name'])) return $Validation;

    $max_size  = 10 * 1024 * 1024; // 10MB
    $allow_ext = array('jpg', 'jpeg', 'png');
    $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (! in_array($ext, $allow_ext, true)) {
        $Validation->set_rule($field_name, 'no_empty', array(
            'message' => 'アップロードできる形式は JPEG（.jpg / .jpeg）または PNG（.png）のみです。iPhoneのHEICはJPEGに変換してからアップロードしてください。',
        ));
        return $Validation;
    }

    $Validation->set_rule($field_name, 'fileSize', array(
        'bytes'   => $max_size,
        'message' => '画像の容量が大きすぎます。10MB以内の画像をアップロードしてください。',
    ));

    return $Validation;
}
add_filter('mwform_validation_mw-wp-form-101249', 'my_mwform_validation_rules');
