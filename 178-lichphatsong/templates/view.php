<?php
defined('ABSPATH') || exit;

$view = s247_view();
$post = get_post();
?>
<div class="s247-outer s247-document s247-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s247_page_head($view['title'], $view['lead']); ?>
    <div class="s247-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s247_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s247-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
