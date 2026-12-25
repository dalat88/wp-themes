<?php
defined('ABSPATH') || exit;

$item = s129_post_item(get_post());
$near = array_slice(array_filter(s129_posts(5), fn ($p) => $p['id'] !== $item['id']), 0, 4);
?>
<div class="s129-container s129-sheetpage">
    <div class="s129-leaflet s129-leaflet-read">
        <article <?php post_class('s129-article'); ?>>
            <?php echo s129_crumbs(); ?>
            <h1><?php echo esc_html($item['title']); ?></h1>
            <p class="s129-article-meta">
                <?php if ($item['cat'] !== '') : ?>
                    <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
                <?php endif; ?>
                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">in ngày <?php echo esc_html(get_the_date('d/m/Y')); ?></time>
            </p>
            <?php the_post_thumbnail('large', array('class' => 's129-article-image')); ?>
            <div class="s129-prose">
                <?php
                if ($item['ready']) {
                    the_content();
                    wp_link_pages();
                } else {
                    echo s129_gap('Tiết mục đang tập', 'Người viết còn tra lại mốc mùa giải và nơi công bố danh hiệu. Bài ra mắt khi hai thứ đó khớp nhau.');
                }
                ?>
            </div>
            <?php
            if (comments_open() && $item['ready']) {
                comments_template();
            }
            ?>
        </article>
        <aside>
            <h2>Tiết mục kế tiếp</h2>
            <?php echo s129_post_grid($near); ?>
        </aside>
    </div>
</div>
