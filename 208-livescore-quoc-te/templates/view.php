<?php
defined('ABSPATH') || exit;

$view = s108_view();
$post = get_post();
?>
<div class="s108-envelope s108-document s108-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s108_page_head($view['title'], $view['lead']); ?>
    <div class="s108-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s108_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s108-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
