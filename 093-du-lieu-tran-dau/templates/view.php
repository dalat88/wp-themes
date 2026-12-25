<?php
defined('ABSPATH') || exit;

$view = s196_view();
$post = get_post();
?>
<div class="s196-shellbox s196-canvas s196-canvas-<?php echo esc_attr($view['view']); ?>">
    <?php echo s196_page_head($view['title'], $view['lead']); ?>
    <div class="s196-canvas-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s196_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s196-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
