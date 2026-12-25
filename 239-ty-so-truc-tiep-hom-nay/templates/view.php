<?php
defined('ABSPATH') || exit;

$view = s104_view();
$post = get_post();
?>
<div class="s104-holder s104-canvas s104-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s104_page_head($view['title'], $view['lead']); ?>
    <div class="s104-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s104_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s104-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
