<?php
defined('ABSPATH') || exit;

$view = s129_view();
$post = get_post();
?>
<div class="s129-container s129-sheetpage s129-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s129_page_head($view['title'], $view['lead']); ?>
    <div class="s129-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s129_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s129-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
