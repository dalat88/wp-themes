<?php
defined('ABSPATH') || exit;

$item = s123_post_item(get_post());
$near = array_slice(array_filter(s123_posts(5), fn ($p) => $p['id'] !== $item['id']), 0, 4);
?>
<div class="s123-holder s123-sheetpage s123-sheetpage-read">
    <article <?php post_class('s123-article'); ?>>
        <?php echo s123_page_head($item['title'], (string) get_post()->post_excerpt); ?>
        <p class="s123-article-meta">
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's123-article-image')); ?>
        <div class="s123-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s123_gap('Bài đang được biên soạn', 'Bài vẫn trên đường bay. Chúng tôi còn đối chiếu thể thức và điểm số trước khi cho hạ cánh.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <?php echo s123_section('Cùng quỹ đạo', s123_post_grid($near)); ?>
</div>
