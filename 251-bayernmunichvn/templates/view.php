<?php
defined('ABSPATH') || exit;

$view = s278_view();
$post = get_post();
?>
<div class="s278-shellbox s278-sheetpage s278-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s278_page_head($view['title'], $view['lead']); ?>
    <div class="s278-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s278_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s278-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
