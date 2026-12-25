<?php
defined('ABSPATH') || exit;

$view = s282_view();
$post = get_post();
?>
<div class="s282-holder s282-sheetpage s282-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s282_page_head($view['title'], $view['lead']); ?>
    <div class="s282-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s282_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s282-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
