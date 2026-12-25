<?php
defined('ABSPATH') || exit;

$item = s163_post_item(get_post());
?>
<div class="s163-holder s163-leaf s163-leaf-single">
    <article <?php post_class('s163-article'); ?>>
        <?php echo s163_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s163-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's163-article-image')); ?>
        <div class="s163-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s163_gap('Bài này đợi kỳ sau', 'Chúng tôi đang viết tiếp phần còn lại và sẽ đăng khi đã soát đủ luật chơi.');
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
