<?php
defined('ABSPATH') || exit;

$view = s202_view();
$post = get_post();
?>
<div class="s202-shellbox s202-folio s202-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s202_page_head($view['title'], $view['lead']); ?>
    <div class="s202-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s202_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s202-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
