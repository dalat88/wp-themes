<?php
defined('ABSPATH') || exit;

$view = s232_view();
$post = get_post();
?>
<div class="s232-envelope s232-sheetpage s232-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s232_page_head($view['title'], $view['lead']); ?>
    <div class="s232-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s232_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s232-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
