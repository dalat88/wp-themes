<?php
defined('ABSPATH') || exit;

$view = s214_view();
$post = get_post();
?>
<div class="s214-holder s214-sheetpage s214-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s214_page_head($view['title'], $view['lead']); ?>
    <div class="s214-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s214_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s214-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
