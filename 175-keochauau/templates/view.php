<?php
defined('ABSPATH') || exit;

$view = s226_view();
$post = get_post();
?>
<div class="s226-shellbox s226-sheetpage s226-sheetpage-<?php echo esc_attr($view['view']); ?>">
    <?php echo s226_page_head($view['title'], $view['lead']); ?>
    <div class="s226-sheetpage-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s226_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s226-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
