<?php
defined('ABSPATH') || exit;

$view = s225_view();
$post = get_post();
?>
<div class="s225-shellbox s225-sheetpage s225-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s225_page_head($view['title'], $view['lead']); ?>
    <div class="s225-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s225_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s225-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
