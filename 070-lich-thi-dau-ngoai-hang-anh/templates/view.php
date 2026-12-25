<?php
defined('ABSPATH') || exit;

$view = s115_view();
$post = get_post();
?>
<div class="s115-envelope s115-folio s115-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s115_page_head($view['title'], $view['lead']); ?>
    <div class="s115-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if ((!get_query_var('s115_tail') || in_array($view['view'], array('team', 'match', 'league', 'es-match'), true)) && trim($post->post_content) !== '') : ?>
        <div class="s115-prose"><?php echo apply_filters('the_content', $post->post_content); ?></div>
    <?php endif; ?>
</div>
