<?php
defined('ABSPATH') || exit;

$item = s126_post_item(get_post());
$near = array_slice(array_filter(s126_posts(7), fn ($p) => $p['id'] !== $item['id']), 0, 5);
?>
<div class="s126-holder s126-sheetpage s126-script">
    <?php echo s126_page_head($item['title'], (string) get_post()->post_excerpt); ?>
    <article <?php post_class('s126-article s126-pane'); ?>>
        <p class="s126-article-meta">
            <?php if ($item['cat'] !== '') : ?>
                <a href="<?php echo esc_url($item['cat_url']); ?>"><?php echo esc_html($item['cat']); ?></a>
            <?php endif; ?>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('d/m/Y')); ?></time>
        </p>
        <?php the_post_thumbnail('large', array('class' => 's126-article-image')); ?>
        <div class="s126-prose">
            <?php
            if ($item['ready']) {
                the_content();
                wp_link_pages();
            } else {
                echo s126_gap('Ghi chú đang dựng dở', 'Bản nháp còn nằm trên dải thời gian. Bài lên khung khi đã khớp từng con số với trận đấu.');
            }
            ?>
        </div>
        <?php
        if (comments_open() && $item['ready']) {
            comments_template();
        }
        ?>
    </article>
    <aside class="s126-pane">
        <h2 class="s126-pane-bar">Ghi chú cùng rãnh</h2>
        <?php echo s126_post_grid($near); ?>
    </aside>
</div>
