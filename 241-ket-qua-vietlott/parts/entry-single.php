<?php
defined('ABSPATH') || exit;

$item = s167_post_item(get_post());
?>
<div class="s167-shellbox s167-leaf s167-file">
    <article <?php post_class('s167-article'); ?>>
        <?php echo s167_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <div class="s167-file-page">
            <p class="s167-article-meta">
                <?php if ($item['cat'] !== '') : ?>
                    <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
                <?php endif; ?>
                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
            </p>
            <?php the_post_thumbnail('large', array('class' => 's167-article-image')); ?>
            <div class="s167-prose">
                <?php
                if ($item['ready']) {
                    the_content();
                    wp_link_pages();
                } else {
                    echo s167_gap('Ngăn này còn để trống', 'Bài đang được viết. Trong lúc chờ, bạn có thể mở ngăn khác để đọc.');
                }
                ?>
            </div>
            <?php
            if (comments_open() && $item['ready']) {
                comments_template();
            }
            ?>
        </div>
    </article>
    <?php get_sidebar(); ?>
</div>
