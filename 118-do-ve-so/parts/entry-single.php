<?php
defined('ABSPATH') || exit;

$item = s169_post_item(get_post());
?>
<div class="s169-casing s169-leaf s169-read">
    <article <?php post_class('s169-article'); ?>>
        <?php echo s169_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s169-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's169-article-image')); ?>
        <div class="s169-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s169_gap('Thư này chưa gửi đi', 'Bài hướng dẫn còn ở bàn biên tập và sẽ lên trang khi soát xong.');
            }
            ?>
        </div>
        <p class="s169-read-go"><a class="s169-button" href="<?php echo esc_url(s169_url('lot-ticket')); ?>">Dò vé của bạn</a></p>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <?php get_sidebar(); ?>
</div>
