<?php
defined('ABSPATH') || exit;

$view = s229_view();
$post = get_post();
?>
<div class="s229-holder s229-sheetpage s229-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s229_page_head($view['title'], $view['lead']); ?>
    <div class="s229-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s229_tail') && trim($post->post_content) !== '') : ?>
        <div class="s229-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
