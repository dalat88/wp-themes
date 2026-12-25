<?php
defined('ABSPATH') || exit;

$item = s125_post_item(get_post());
$near = array_slice(array_filter(s125_posts(6), fn ($p) => $p['id'] !== $item['id']), 0, 5);
?>
<div class="s125-casing s125-canvas s125-canvas-read">
    <?php echo s125_page_head($item['title'], (string) get_post()->post_excerpt); ?>
    <article <?php post_class('s125-article'); ?>>
        <p class="s125-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">chép ngày <?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's125-article-image')); ?>
        <div class="s125-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s125_gap('Bài đang được biên soạn', 'Trang giấy này mới có tiêu đề. Phần chữ sẽ được chép vào sau khi các phép đếm đã cộng lại lần hai.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
        <?php echo s125_section('Trang kế tiếp trong sổ', s125_post_grid($near)); ?>
    </article>
</div>
