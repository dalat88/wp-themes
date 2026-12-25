<?php
defined('ABSPATH') || exit;

$item = s201_post_item(get_post());
?>
<div class="s201-outer s201-canvas s201-canvas-single">
    <article <?php post_class('s201-article'); ?>>
        <?php echo s201_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s201-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's201-article-image')); ?>
        <div class="s201-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s201_gap('Bài đang được biên soạn', S201_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
