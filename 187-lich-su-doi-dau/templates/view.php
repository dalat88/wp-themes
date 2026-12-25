<?php
defined('ABSPATH') || exit;

$view = s137_view();
$post = get_post();
?>
<div class="s137-container s137-sheetpage s137-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s137_page_head($view['title'], $view['lead']); ?>
    <div class="s137-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s137_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s137-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
