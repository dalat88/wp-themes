<?php
defined('ABSPATH') || exit;

$item = s204_post_item(get_post());
?>
<div class="s204-container s204-sheetpage s204-sheetpage-single">
    <article <?php post_class('s204-article'); ?>>
        <?php echo s204_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s204-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's204-article-image')); ?>
        <div class="s204-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s204_gap('Bài đang được biên soạn', S204_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
