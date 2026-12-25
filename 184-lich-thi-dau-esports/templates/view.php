<?php
defined('ABSPATH') || exit;

$view = s190_view();
$post = get_post();
?>
<div class="s190-holder s190-sheetpage s190-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s190_page_head($view['title'], $view['lead']); ?>
    <div class="s190-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s190_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s190-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
