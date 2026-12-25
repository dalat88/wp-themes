<?php
defined('ABSPATH') || exit;

$item = s243_post_item(get_post());
?>
<div class="s243-casing s243-sheetpage s243-sheetpage-single">
    <article <?php post_class('s243-article'); ?>>
        <?php echo s243_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s243-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's243-article-image')); ?>
        <div class="s243-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s243_gap('Bài đang được biên soạn', S243_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
