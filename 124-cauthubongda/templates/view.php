<?php
defined('ABSPATH') || exit;

$view = s284_view();
$post = get_post();
?>
<div class="s284-holder s284-canvas s284-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s284_page_head($view['title'], $view['lead']); ?>
    <div class="s284-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s284_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match', 'player'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s284-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
