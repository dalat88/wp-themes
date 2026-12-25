<?php
defined('ABSPATH') || exit;

$view = s138_view();
$post = get_post();
?>
<div class="s138-container s138-document s138-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s138_page_head($view['title'], $view['lead']); ?>
    <div class="s138-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s138_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s138-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
