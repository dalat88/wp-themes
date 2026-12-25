<?php
defined('ABSPATH') || exit;

$item = s135_post_item(get_post());
?>
<div class="s135-container s135-document s135-document-single">
    <article <?php post_class('s135-article'); ?>>
        <?php echo s135_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s135-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's135-article-image')); ?>
        <div class="s135-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s135_gap('Bài đang được biên soạn', S135_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
