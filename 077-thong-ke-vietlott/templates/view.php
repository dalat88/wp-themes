<?php
defined('ABSPATH') || exit;

$view = s170_view();
$post = get_post();
?>
<div class="s170-outer s170-view s170-view-<?php echo esc_attr($view['view']); ?>">
    <?php echo s170_page_head($view['title'], $view['lead']); ?>
    <div class="s170-view-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s170_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s170-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
