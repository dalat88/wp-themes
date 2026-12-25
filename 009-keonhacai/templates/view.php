<?php
defined('ABSPATH') || exit;

$view = s222_view();
$post = get_post();
?>
<div class="s222-holder s222-document s222-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s222_page_head($view['title'], $view['lead']); ?>
    <div class="s222-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s222_tail') || in_array($view['view'], array('team', 'match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s222-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
