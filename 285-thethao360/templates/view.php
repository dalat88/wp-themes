<?php
defined('ABSPATH') || exit;

$view = s257_view();
$post = get_post();
?>
<div class="s257-shellbox s257-sheetpage s257-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s257_page_head($view['title'], $view['lead']); ?>
    <div class="s257-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s257_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s257-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
