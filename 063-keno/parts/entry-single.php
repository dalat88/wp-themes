<?php
defined('ABSPATH') || exit;

$item = s166_post_item(get_post());
?>
<div class="s166-casing s166-canvas s166-read">
    <article <?php post_class('s166-article'); ?>>
        <?php echo s166_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s166-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's166-article-image')); ?>
        <div class="s166-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s166_gap('Bài về Keno này chưa viết xong', 'Người viết còn đang soát lại số liệu, mời bạn ghé lại sau vài kỳ quay.');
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
