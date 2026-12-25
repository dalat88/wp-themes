<?php
defined('ABSPATH') || exit;

$view = s210_view();
$post = get_post();
?>
<div class="s210-outer s210-sheetpage s210-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s210_page_head($view['title'], $view['lead']); ?>
    <div class="s210-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s210_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s210-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
