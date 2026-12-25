<?php
defined('ABSPATH') || exit;

$item = s164_post_item(get_post());
?>
<div class="s164-shellbox s164-view s164-view-single">
    <article <?php post_class('s164-article'); ?>>
        <?php echo s164_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s164-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's164-article-image')); ?>
        <div class="s164-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s164_gap('Trục chưa dừng', 'Nội dung bài còn đang hoàn thiện, các ví dụ về bộ ba chữ số đang được tính lại.');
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
