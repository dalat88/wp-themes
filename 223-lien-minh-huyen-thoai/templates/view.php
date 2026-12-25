<?php
defined('ABSPATH') || exit;

$view = s182_view();
$post = get_post();
?>
<div class="s182-holder s182-canvas s182-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s182_page_head($view['title'], $view['lead']); ?>
    <div class="s182-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s182_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s182-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
