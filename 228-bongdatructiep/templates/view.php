<?php
defined('ABSPATH') || exit;

$view = s241_view();
$post = get_post();
?>
<div class="s241-casing s241-document s241-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s241_page_head($view['title'], $view['lead']); ?>
    <div class="s241-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s241_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s241-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
