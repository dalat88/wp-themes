<?php
defined('ABSPATH') || exit;

$view = s117_view();
$post = get_post();
?>
<div class="s117-container s117-document s117-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s117_page_head($view['title'], $view['lead']); ?>
    <div class="s117-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s117_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s117-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
