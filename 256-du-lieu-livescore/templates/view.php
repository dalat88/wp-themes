<?php
defined('ABSPATH') || exit;

$view = s193_view();
$post = get_post();
?>
<div class="s193-holder s193-document s193-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s193_page_head($view['title'], $view['lead']); ?>
    <div class="s193-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s193_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s193-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
