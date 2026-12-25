<?php
defined('ABSPATH') || exit;

$item = s146_post_item(get_post());
?>
<div class="s146-container s146-document s146-document-single">
    <article <?php post_class('s146-article'); ?>>
        <?php echo s146_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s146-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's146-article-image')); ?>
        <div class="s146-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s146_gap('Bài đang được biên soạn', S146_SITE['brand'] . ' sẽ đăng bài này sau khi biên tập xong.');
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
