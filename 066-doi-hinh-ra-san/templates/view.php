<?php
defined('ABSPATH') || exit;

$view = s139_view();
$post = get_post();
?>
<div class="s139-outer s139-folio s139-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s139_page_head($view['title'], $view['lead']); ?>
    <div class="s139-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s139_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s139-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
