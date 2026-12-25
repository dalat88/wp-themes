<?php
defined('ABSPATH') || exit;

$view = s283_view();
$post = get_post();
?>
<div class="s283-envelope s283-folio s283-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s283_page_head($view['title'], $view['lead']); ?>
    <div class="s283-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s283_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match', 'player'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s283-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
