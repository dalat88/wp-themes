<?php
defined('ABSPATH') || exit;

$item = s294_post_item(get_post());
?>
<div class="s294-holder s294-sheetpage s294-sheetpage-single">
    <article <?php post_class('s294-article'); ?>>
        <?php echo s294_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s294-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's294-article-image')); ?>
        <div class="s294-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s294_gap('Bài đang được biên soạn', S294_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <?php get_sidebar(); ?>
</div>
