<?php
defined('ABSPATH') || exit;

$view = s279_view();
$post = get_post();
?>
<div class="s279-container s279-canvas s279-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s279_page_head($view['title'], $view['lead']); ?>
    <div class="s279-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s279_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s279-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
