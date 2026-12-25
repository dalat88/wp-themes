<?php
defined('ABSPATH') || exit;

$item = s128_post_item(get_post());
$near = array_slice(array_filter(s128_posts(5), fn ($p) => $p['id'] !== $item['id']), 0, 4);
?>
<div class="s128-outer s128-sheetpage s128-sheetpage-sheet">
    <article <?php post_class('s128-article s128-sheet'); ?>>
        <?php echo s128_crumbs(); ?>
        <h1><?php echo esc_html($item['title']); ?></h1>
        <p class="s128-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">dán ngày <?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's128-article-image')); ?>
        <div class="s128-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s128_gap('Tờ giấy còn để trắng', 'Bài sẽ được dán lên bảng khi người viết xem xong số liệu cả mùa của đội.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <aside class="s128-notice s128-notice-side">
        <h2>Giấy dán bên cạnh</h2>
        <?php echo s128_post_grid($near); ?>
    </aside>
</div>
