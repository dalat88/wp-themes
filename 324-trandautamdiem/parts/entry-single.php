<?php
defined('ABSPATH') || exit;

$item = s239_post_item(get_post());
?>
<div class="s239-casing s239-view s239-view-single">
    <article <?php post_class('s239-article'); ?>>
        <?php echo s239_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s239-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's239-article-image')); ?>
        <div class="s239-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s239_gap('Bài đang được biên soạn', S239_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
