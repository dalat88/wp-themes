<?php
defined('ABSPATH') || exit;

$item = s288_post_item(get_post());
?>
<div class="s288-shellbox s288-sheetpage s288-sheetpage-single">
    <article <?php post_class('s288-article'); ?>>
        <?php echo s288_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s288-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's288-article-image')); ?>
        <div class="s288-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s288_gap('Bài đang được biên soạn', S288_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
