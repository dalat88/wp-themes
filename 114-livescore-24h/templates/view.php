<?php
defined('ABSPATH') || exit;

$view = s106_view();
$post = get_post();
?>
<div class="s106-casing s106-document s106-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s106_page_head($view['title'], $view['lead']); ?>
    <div class="s106-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s106_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s106-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
