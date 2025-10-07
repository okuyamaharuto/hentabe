<?php global $toc; ?>
<div class="sidebar-container">
    <p class="side-info">新規投稿はこちら</p>
    <div class="postlist">
        <aside>
            

            <ul class="side-free-content">
            
                <?php
                $aPosts = get_posts([
                    'posts_per_page' => 10, //件数の指定
                    'orderby' => 'date', //並び順の対象（date=投稿日時）
                    'order' => 'DESC', //並び順を新しい順に
                    'post_type' => 'post', //投稿データが対象（pageにすると固定ページ）
                    'post_status' => 'publish', //公開されているデータが対象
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




                        
                        echo'<li class="postcard2" onclick="location.href=\'' . esc_url($sPostHref) . '\'">';
                        
                                echo '<div class="side-postimage">';
                                if (has_post_thumbnail($post->ID)) {
                                echo '<a href="' . esc_url($sPostHref) . '">' . get_the_post_thumbnail($post->ID, 'medium', ['class' => 'side-postlist-image']) . '</a>';
                                } else {
                                    echo '<img src="' . esc_url( get_theme_file_uri("images/noneimage.png") ) . '" alt="投稿一覧画像" class="side-postlist-image">';
                                }
                                echo '</div>';
                                echo '<div class="posttext">';
                                    echo '<h3 class="side-posttitle">' . esc_html($sPostTitle) . '</a></h3>';
                                    echo '<p class="side-post-excerpt">' . esc_html($sPostContent) . '</p>';
                                    
                                echo '</div>';
                        echo '</li>';



                }
                ?>


            </div><!--/.wrap-->

<!-- 目次をサイドバーに表示 -->
            <?php if (isset($toc) && !empty($toc)): ?>
                <nav class="sidebar-toc">
                    <p class="side-midashi2">目次</p>
                    <ol class="midashi-ol2">
                        <?php foreach ($toc as $item): ?>
                            <li class="midashi-li"><a class="mokuzilink" href="#<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['text']); ?></a></li>
                        <?php endforeach; ?>
                    </ol>
                </nav>
            <?php endif; ?>
            </div>
            
            </div>

