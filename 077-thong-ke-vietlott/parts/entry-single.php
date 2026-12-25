<?php
defined('ABSPATH') || exit;

$item = s170_post_item(get_post());
?>
<div class="s170-outer s170-view">
    <article <?php post_class('s170-article'); ?>>
        <?php echo s170_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <div class="s170-journal-page">
            <div class="s170-journal-text">
                <p class="s170-article-meta">
                    <?php if ($item['cat'] !== '') : ?>
                        <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
                    <?php endif; ?>
                    <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
                </p>
                <?php the_post_thumbnail('large', array('class' => 's170-article-image')); ?>
                <div class="s170-prose">
                    <?php
                    if ($item['ready']) {
                        the_content();
                        wp_link_pages();
                    } else {
                        echo s170_gap('Ghi chép này chưa hoàn tất', 'Phần chữ sẽ được bổ sung sau khi các phép đếm trong bài được kiểm lại.');
                    }
                    ?>
                </div>
                <?php
                if (comments_open() && $item['ready']) {
                    comments_template();
                }
                ?>
            </div>
            <?php get_sidebar(); ?>
        </div>
    </article>
</div>
