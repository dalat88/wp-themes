<?php
defined('ABSPATH') || exit;

$view = s110_view();
$post = get_post();
?>
<div class="s110-holder s110-folio s110-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s110_page_head($view['title'], $view['lead']); ?>
    <div class="s110-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s110_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s110-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
