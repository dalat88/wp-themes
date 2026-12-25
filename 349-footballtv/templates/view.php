<?php
defined('ABSPATH') || exit;

$view = s243_view();
$post = get_post();
?>
<div class="s243-casing s243-sheetpage s243-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s243_page_head($view['title'], $view['lead']); ?>
    <div class="s243-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s243_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s243-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
