<?php
defined('ABSPATH') || exit;

$item = s187_post_item(get_post());
?>
<div class="s187-holder s187-sheetpage s187-sheetpage-single">
    <article <?php post_class('s187-article'); ?>>
        <?php echo s187_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s187-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's187-article-image')); ?>
        <div class="s187-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s187_gap('Bài đang được biên soạn', S187_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
