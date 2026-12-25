<?php
defined('ABSPATH') || exit;

$item = s130_post_item(get_post());
$near = array_slice(array_filter(s130_posts(5), fn ($p) => $p['id'] !== $item['id']), 0, 4);
?>
<div class="s130-holder s130-sheetpage">
    <?php echo s130_page_head($item['title'], (string) get_post()->post_excerpt ?: 'Bài thuộc chuyên mục ' . $item['cat'] . ', đăng ngày ' . s130_time('d/m/Y', $item['ts']) . '.'); ?>
    <article <?php post_class('s130-article'); ?>>
        <?php the_post_thumbnail('large', array('class' => 's130-article-image')); ?>
        <div class="s130-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s130_gap('Phép tính còn dang dở', 'Bài có đề bài rồi nhưng chưa có lời giải. Người viết đang dò lại từng bàn ghi, bàn thua.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <section class="s130-reads">
        <h2 class="s130-pin">Cộng thêm vài bài</h2>
        <?php echo s130_post_grid($near); ?>
    </section>
</div>
