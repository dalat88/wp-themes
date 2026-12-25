<?php
defined('ABSPATH') || exit;

$view = s130_view();
$post = get_post();
?>
<div class="s130-holder s130-sheetpage s130-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s130_page_head($view['title'], $view['lead']); ?>
    <div class="s130-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s130_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s130-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
