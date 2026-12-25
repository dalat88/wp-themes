<?php
defined('ABSPATH') || exit;

$view = s127_view();
$post = get_post();
?>
<div class="s127-envelope s127-folio s127-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s127_page_head($view['title'], $view['lead']); ?>
    <div class="s127-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s127_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s127-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
