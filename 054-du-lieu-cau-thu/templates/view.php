<?php
defined('ABSPATH') || exit;

$view = s195_view();
$post = get_post();
?>
<div class="s195-shellbox s195-sheetpage s195-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s195_page_head($view['title'], $view['lead']); ?>
    <div class="s195-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s195_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s195-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
