<?php
defined('ABSPATH') || exit;

$view = s271_view();
$post = get_post();
?>
<div class="s271-envelope s271-document s271-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s271_page_head($view['title'], $view['lead']); ?>
    <div class="s271-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s271_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s271-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
