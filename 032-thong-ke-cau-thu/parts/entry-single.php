<?php
defined('ABSPATH') || exit;

$item = s127_post_item(get_post());
$near = array_slice(array_filter(s127_posts(6), fn ($p) => $p['id'] !== $item['id']), 0, 5);
?>
<div class="s127-envelope s127-folio">
    <?php echo s127_page_head($item['title'], (string) get_post()->post_excerpt); ?>
    <article <?php post_class('s127-article s127-face-up'); ?>>
        <p class="s127-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's127-article-image')); ?>
        <div class="s127-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s127_gap('Mặt thẻ này chưa in', 'Người viết đang so lại số phút và số bàn của từng cầu thủ trước khi cho in.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <section class="s127-showall-backs">
        <h2 class="s127-tier-title">Rút thêm thẻ khác</h2>
        <?php echo s127_post_grid($near); ?>
    </section>
</div>
