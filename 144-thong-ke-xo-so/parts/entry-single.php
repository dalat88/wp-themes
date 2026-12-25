<?php
defined('ABSPATH') || exit;

$item = s157_post_item(get_post());
?>
<div class="s157-container s157-leaf s157-leaf-single">
    <article <?php post_class('s157-article'); ?>>
        <?php echo s157_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s157-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's157-article-image')); ?>
        <div class="s157-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s157_gap('Bài đang được biên soạn', S157_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
