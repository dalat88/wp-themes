<?php
defined('ABSPATH') || exit;

$view = s260_view();
$post = get_post();
?>
<div class="s260-holder s260-document s260-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s260_page_head($view['title'], $view['lead']); ?>
    <div class="s260-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s260_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s260-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
