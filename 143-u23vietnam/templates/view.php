<?php
defined('ABSPATH') || exit;

$view = s293_view();
$post = get_post();
?>
<div class="s293-outer s293-view s293-view-<?php echo esc_attr($view['view']); ?>">
    <?php echo s293_page_head($view['title'], $view['lead']); ?>
    <div class="s293-view-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s293_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s293-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
