<?php
defined('ABSPATH') || exit;

$view = s122_view();
$post = get_post();
?>
<div class="s122-outer s122-sheetpage s122-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s122_page_head($view['title'], $view['lead']); ?>
    <div class="s122-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s122_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s122-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
