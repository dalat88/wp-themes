<?php
defined('ABSPATH') || exit;

$item = s165_post_item(get_post());
?>
<div class="s165-container s165-sheetpage s165-sheetpage-single">
    <article <?php post_class('s165-article'); ?>>
        <?php echo s165_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s165-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's165-article-image')); ?>
        <div class="s165-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s165_gap('Bài này còn thiếu một nửa', 'Phần còn lại đang được viết. Bạn quay lại sau để đọc trọn vẹn.');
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
