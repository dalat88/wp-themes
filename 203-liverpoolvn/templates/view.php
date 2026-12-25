<?php
defined('ABSPATH') || exit;

$view = s272_view();
$post = get_post();
?>
<div class="s272-holder s272-document s272-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s272_page_head($view['title'], $view['lead']); ?>
    <div class="s272-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s272_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s272-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
