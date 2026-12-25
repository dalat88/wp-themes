<?php
defined('ABSPATH') || exit;

$view = s131_view();
$post = get_post();
?>
<div class="s131-container s131-sheetpage s131-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s131_page_head($view['title'], $view['lead']); ?>
    <div class="s131-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s131_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s131-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
