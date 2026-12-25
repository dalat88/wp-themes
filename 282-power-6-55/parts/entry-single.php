<?php
defined('ABSPATH') || exit;

$item = s161_post_item(get_post());
?>
<div class="s161-container s161-leaf s161-leaf-single">
    <article <?php post_class('s161-article'); ?>>
        <?php echo s161_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s161-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's161-article-image')); ?>
        <div class="s161-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s161_gap('Bài chưa mở khoá', 'Người viết còn kiểm lại thể lệ và số tiền thưởng trước khi đưa bài này lên.');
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
