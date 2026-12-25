<?php
defined('ABSPATH') || exit;

$view = s295_view();
$post = get_post();
?>
<div class="s295-casing s295-sheetpage s295-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s295_page_head($view['title'], $view['lead']); ?>
    <div class="s295-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s295_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s295-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
