<?php
defined('ABSPATH') || exit;

$view = s251_view();
$post = get_post();
?>
<div class="s251-container s251-sheetpage s251-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s251_page_head($view['title'], $view['lead']); ?>
    <div class="s251-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s251_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s251-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
