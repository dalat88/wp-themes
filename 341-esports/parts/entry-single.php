<?php
defined('ABSPATH') || exit;

$item = s181_post_item(get_post());
?>
<div class="s181-container s181-canvas s181-canvas-single">
    <article <?php post_class('s181-article'); ?>>
        <?php echo s181_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s181-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's181-article-image')); ?>
        <div class="s181-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s181_gap('Bài đang được biên soạn', S181_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
