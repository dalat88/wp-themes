<?php
defined('ABSPATH') || exit;

$view = s121_view();
$post = get_post();
?>
<div class="s121-holder s121-document s121-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s121_page_head($view['title'], $view['lead']); ?>
    <div class="s121-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s121_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s121-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
