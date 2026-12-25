<?php
defined('ABSPATH') || exit;

$view = s158_view();
$post = get_post();
?>
<div class="s158-holder s158-folio s158-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s158_page_head($view['title'], $view['lead']); ?>
    <div class="s158-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s158_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s158-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
