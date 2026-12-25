<?php
defined('ABSPATH') || exit;

$view = s255_view();
$post = get_post();
?>
<div class="s255-container s255-sheetpage s255-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s255_page_head($view['title'], $view['lead']); ?>
    <div class="s255-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s255_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s255-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
