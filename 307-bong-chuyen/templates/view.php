<?php
defined('ABSPATH') || exit;

$view = s177_view();
$post = get_post();
?>
<div class="s177-holder s177-view s177-view-<?php echo esc_attr($view['view']); ?>">
    <?php echo s177_page_head($view['title'], $view['lead']); ?>
    <div class="s177-view-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s177_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s177-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
