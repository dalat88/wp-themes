<?php
defined('ABSPATH') || exit;

$view = s221_view();
$post = get_post();
?>
<div class="s221-envelope s221-canvas s221-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s221_page_head($view['title'], $view['lead']); ?>
    <div class="s221-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s221_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s221-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
