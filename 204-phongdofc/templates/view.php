<?php
defined('ABSPATH') || exit;

$view = s238_view();
$post = get_post();
?>
<div class="s238-outer s238-folio s238-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s238_page_head($view['title'], $view['lead']); ?>
    <div class="s238-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s238_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s238-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
