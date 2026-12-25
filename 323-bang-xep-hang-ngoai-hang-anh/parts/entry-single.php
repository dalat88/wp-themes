<?php
defined('ABSPATH') || exit;

$item = s122_post_item(get_post());
$near = array_slice(array_filter(s122_posts(7), fn ($p) => $p['id'] !== $item['id']), 0, 5);
?>
<div class="s122-outer s122-sheetpage s122-sheetpage-read">
    <article <?php post_class('s122-article'); ?>>
        <?php echo s122_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s122-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's122-article-image')); ?>
        <div class="s122-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s122_gap('Bài đang được biên soạn', 'Tầng này còn đang sửa. Bài sẽ mở cửa khi người viết dò xong số liệu từng đội.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <?php echo s122_section('Lên tầng tiếp theo', s122_post_grid($near)); ?>
</div>
