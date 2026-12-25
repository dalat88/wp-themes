<?php
defined('ABSPATH') || exit;

$view = s164_view();
$post = get_post();
?>
<div class="s164-shellbox s164-view s164-view-<?php echo esc_attr($view['view']); ?>">
    <?php echo s164_page_head($view['title'], $view['lead']); ?>
    <div class="s164-view-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s164_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s164-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
