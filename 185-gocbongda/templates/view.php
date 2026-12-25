<?php
defined('ABSPATH') || exit;

$view = s259_view();
$post = get_post();
?>
<div class="s259-holder s259-sheetpage s259-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s259_page_head($view['title'], $view['lead']); ?>
    <div class="s259-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s259_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s259-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
