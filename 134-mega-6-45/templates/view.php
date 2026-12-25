<?php
defined('ABSPATH') || exit;

$view = s162_view();
$post = get_post();
?>
<div class="s162-holder s162-view s162-view-<?php echo esc_attr($view['view']); ?>">
    <?php echo s162_page_head($view['title'], $view['lead']); ?>
    <div class="s162-view-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s162_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s162-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
