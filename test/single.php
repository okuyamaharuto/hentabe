<!-- 投稿ページのテンプレ -->

<?php get_header(); ?>
<div class="wrapper">
  <main class="singlemain">
    <?php if ( have_posts() ) : ?>
      <?php while( have_posts() ) : the_post(); ?>
        
<h1><?php the_title(); ?></h1>
      <?php
      if(has_post_thumbnail()){
        the_post_thumbnail();
      }else{
        echo '<img src="' . esc_url( get_theme_file_uri( "images/yasai.jpeg")) . '">';
      }
      ?>
      
<?php
global $toc;
$content_string = get_the_content();

//目次用配列
$toc = [];
$h2_count = 1;

//h2タグを抽出して目次配列に追加、idを自動付与
$content_string = preg_replace_callback(
    '/<h2([^>]*)>(.*?)<\/h2>/i',
    function($matches) use (&$toc, &$h2_count) {
        $id = 'midasi' . $h2_count;
        $toc[] = [
            'id' => $id,
            'text' => strip_tags($matches[2])
        ];
        $h2_count++;
        //h2タグにid属性を追加
        return '<h2 id="' . $id . '"' . $matches[1] . '>' . $matches[2] . '</h2>';
    },
    $content_string
);

//pにhonbun付与
$content_string = preg_replace('/<p(\s|>)/', '<p class="honbun"$1', $content_string);
?>

<!-- 目次 -->
<?php if (!empty($toc)): ?>

  <div class="mokuzi-container">
  <nav class="toc">
      <p class="mokuzimozi">目次</p>
    <ol>
      <?php foreach ($toc as $item): ?>
        <li class="toc-item"><a class="mokuzilink" href="#<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['text']); ?></a></li>
      <?php endforeach; ?>
    </ol>
  </nav>
<?php endif; ?>
</div>

<div class="wysiwyg-editor">
  <?php echo $content_string; ?>
</div>

<div class="pagetop-return">
  <!--<a class="topbutton" href="#top">↑</a> -->
  <button class="topbutton" onclick="window.scrollTo({top: 0, behavior: 'smooth'});">↑</button>
</div>
      <?php endwhile;?>
    <?php endif; ?>
  </main>
  <?php get_sidebar(); ?>
  </div>
    
<?php get_footer(); ?>