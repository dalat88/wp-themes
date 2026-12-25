<?php
defined('ABSPATH') || exit;

$view = s181_view();
$post = get_post();
?>
<div class="s181-container s181-canvas s181-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s181_page_head($view['title'], $view['lead']); ?>
    <div class="s181-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s181_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s181-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
