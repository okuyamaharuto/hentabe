<?php get_header(); ?>
    <main class="main">

     <!-- カテゴリーナビゲーション -->
        <nav class="category-nav">
            <ul class="category-list">
                <li>
  <a href="<?php echo esc_url(home_url('/')); ?>"
     class="category-button<?php if (is_home() || is_front_page() || is_category() === false) echo ' active'; ?>">
    すべて
  </a>
</li>
<?php
$categories = get_categories([
    'hide_empty' => true,
]);
foreach ($categories as $category) {
    $is_active = is_category($category->term_id) ? ' active' : '';
    echo '<li><a href="' . esc_url(get_category_link($category->term_id)) . '" class="category-button' . $is_active . '">' . esc_html($category->name) . '</a></li>';
}
?>
            </ul>
        </nav>

        <section class="blog">
            <h2 class="headline-blog">カテゴリー:『<?php single_cat_title(); ?>』の歴史一覧</h2>
            <div class="wrap">
                <div class="postlist">
                <?php
                $aPosts = get_posts([
                    'posts_per_page' => 10, //件数の指定
                    'orderby' => 'date', //並び順の対象（date=投稿日時）
                    'order' => 'DESC', //並び順を新しい順に
                    'post_type' => 'post', //投稿データが対象（pageにすると固定ページ）
                    'post_status' => 'publish', //公開されているデータが対象
                    'cat' => get_queried_object_id(), 
                ]);
                foreach ($aPosts as $post) {
                    //HTMLとして表示したい情報をまとめる
                    $aCategory = get_the_category();
                    $sCategoryHref = $aCategory[0]->slug;
                    $sCategoryName = $aCategory[0]->cat_name;
                    $sPostHref = get_permalink($post->ID);
                    $sPostTitle = $post->post_title;
                    $sPostContent = get_the_excerpt($post->ID);
                    
                    $sPostDate = mysql2date('Y.m.d', $post->post_date);

                    





                        echo'<div class="postcard">';

                        

                    
                        


                        echo'<div class="postall">';
                                echo '<div class="postimage">';
                                if (has_post_thumbnail($post->ID)) {
                                echo '<a href="' . esc_url($sPostHref) . '">' . get_the_post_thumbnail($post->ID, 'medium', ['class' => 'postlist-image']) . '</a>';
                                } else {
                                    echo '<img src="' . esc_url( get_theme_file_uri("images/noneimage.png") ) . '" alt="投稿一覧画像" class="postlist-image">';
                                }
                                echo '</div>';
                                echo '<div class="posttext">';
                                    echo '<h3 class="posttitle"><a href="' . esc_url($sPostHref) . '">' . esc_html($sPostTitle) . '</a></h3>';
                                    echo '<p class="post-excerpt">' . esc_html($sPostContent) . '</p>';
                                    
                                    echo '<button onclick="location.href=\'' . esc_url($sPostHref) . '\'" class="readmore">続きを読む</button>';
                                echo '</div>';
                        echo '</div>';
                        echo '</div>';
                        
                        
                        



                }
                ?>
            </div><!--/.wrap-->
        </section>




        <!-- ウィジェット  {?php dynamic_sidebar( "sidebar-widget" ); ?> -->
        

    </main>

<?php get_footer(); ?>





