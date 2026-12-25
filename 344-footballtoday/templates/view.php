<?php
defined('ABSPATH') || exit;

$view = s218_view();
$post = get_post();
?>
<div class="s218-holder s218-document s218-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s218_page_head($view['title'], $view['lead']); ?>
    <div class="s218-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s218_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s218-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
