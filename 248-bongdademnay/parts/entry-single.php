<?php
defined('ABSPATH') || exit;

$item = s214_post_item(get_post());
?>
<div class="s214-holder s214-sheetpage s214-sheetpage-single">
    <article <?php post_class('s214-article'); ?>>
        <?php echo s214_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s214-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's214-article-image')); ?>
        <div class="s214-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s214_gap('Bài đang được biên soạn', S214_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
