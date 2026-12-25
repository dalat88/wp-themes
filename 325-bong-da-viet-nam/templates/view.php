<?php
defined('ABSPATH') || exit;

$view = s146_view();
$post = get_post();
?>
<div class="s146-container s146-document s146-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s146_page_head($view['title'], $view['lead']); ?>
    <div class="s146-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s146_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s146-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
