<?php
defined('ABSPATH') || exit;

$view = s128_view();
$post = get_post();
?>
<div class="s128-outer s128-sheetpage s128-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s128_page_head($view['title'], $view['lead']); ?>
    <div class="s128-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s128_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s128-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
