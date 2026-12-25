<?php
defined('ABSPATH') || exit;

$view = s298_view();
$post = get_post();
?>
<div class="s298-envelope s298-canvas s298-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s298_page_head($view['title'], $view['lead']); ?>
    <div class="s298-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s298_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s298-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
