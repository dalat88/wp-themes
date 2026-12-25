<?php
defined('ABSPATH') || exit;

$item = s193_post_item(get_post());
?>
<div class="s193-holder s193-document s193-document-single">
    <article <?php post_class('s193-article'); ?>>
        <?php echo s193_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s193-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's193-article-image')); ?>
        <div class="s193-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s193_gap('Bài đang được biên soạn', S193_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
