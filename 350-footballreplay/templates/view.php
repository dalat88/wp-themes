<?php
defined('ABSPATH') || exit;

$view = s250_view();
$post = get_post();
?>
<div class="s250-container s250-sheetpage s250-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s250_page_head($view['title'], $view['lead']); ?>
    <div class="s250-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s250_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s250-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
