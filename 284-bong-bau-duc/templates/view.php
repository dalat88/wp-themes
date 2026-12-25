<?php
defined('ABSPATH') || exit;

$view = s179_view();
$post = get_post();
?>
<div class="s179-casing s179-sheetpage s179-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s179_page_head($view['title'], $view['lead']); ?>
    <div class="s179-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s179_tail') && trim($post->post_content) !== '') : ?>
        <div class="s179-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
