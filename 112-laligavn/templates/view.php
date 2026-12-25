<?php
defined('ABSPATH') || exit;

$view = s264_view();
$post = get_post();
?>
<div class="s264-holder s264-canvas s264-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s264_page_head($view['title'], $view['lead']); ?>
    <div class="s264-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s264_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s264-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
