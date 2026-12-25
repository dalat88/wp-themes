<?php
defined('ABSPATH') || exit;

$view = s136_view();
$post = get_post();
?>
<div class="s136-container s136-folio s136-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s136_page_head($view['title'], $view['lead']); ?>
    <div class="s136-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s136_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s136-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
