<?php
defined('ABSPATH') || exit;

$view = s200_view();
$post = get_post();
?>
<div class="s200-casing s200-document s200-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s200_page_head($view['title'], $view['lead']); ?>
    <div class="s200-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s200_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s200-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
