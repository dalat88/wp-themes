<?php
defined('ABSPATH') || exit;

$item = s162_post_item(get_post());
?>
<div class="s162-holder s162-view s162-view-single">
    <article <?php post_class('s162-article'); ?>>
        <?php echo s162_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s162-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's162-article-image')); ?>
        <div class="s162-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s162_gap('Bóng này chưa rơi', 'Bài viết còn đang soạn. Mời bạn đọc một bài khác trong phần Đọc tiếp.');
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
