<?php
defined('ABSPATH') || exit;

$view = s245_view();
$post = get_post();
?>
<div class="s245-casing s245-sheetpage s245-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s245_page_head($view['title'], $view['lead']); ?>
    <div class="s245-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s245_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s245-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
