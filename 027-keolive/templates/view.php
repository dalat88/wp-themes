<?php
defined('ABSPATH') || exit;

$view = s227_view();
$post = get_post();
?>
<div class="s227-holder s227-document s227-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s227_page_head($view['title'], $view['lead']); ?>
    <div class="s227-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s227_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s227-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
