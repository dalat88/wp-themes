<?php
defined('ABSPATH') || exit;

$view = s142_view();
$post = get_post();
?>
<div class="s142-casing s142-folio s142-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s142_page_head($view['title'], $view['lead']); ?>
    <div class="s142-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s142_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s142-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
