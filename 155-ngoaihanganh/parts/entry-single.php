<?php
defined('ABSPATH') || exit;

$item = s261_post_item(get_post());
?>
<div class="s261-shellbox s261-canvas s261-canvas-single">
    <article <?php post_class('s261-article'); ?>>
        <?php echo s261_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s261-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's261-article-image')); ?>
        <div class="s261-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s261_gap('Bài đang được biên soạn', S261_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
