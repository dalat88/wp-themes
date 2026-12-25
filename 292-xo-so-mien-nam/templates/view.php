<?php
defined('ABSPATH') || exit;

$view = s154_view();
$post = get_post();
?>
<div class="s154-container s154-document s154-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s154_page_head($view['title'], $view['lead']); ?>
    <div class="s154-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s154_tail') && trim($post->post_content) !== '') : ?>
        <div class="s154-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
