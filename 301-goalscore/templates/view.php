<?php
defined('ABSPATH') || exit;

$view = s201_view();
$post = get_post();
?>
<div class="s201-outer s201-canvas s201-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s201_page_head($view['title'], $view['lead']); ?>
    <div class="s201-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s201_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s201-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
