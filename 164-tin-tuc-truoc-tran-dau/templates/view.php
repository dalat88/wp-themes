<?php
defined('ABSPATH') || exit;

$view = s140_view();
$post = get_post();
?>
<div class="s140-outer s140-document s140-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s140_page_head($view['title'], $view['lead']); ?>
    <div class="s140-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s140_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s140-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
