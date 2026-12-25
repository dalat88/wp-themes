<?php
defined('ABSPATH') || exit;

$view = s172_view();
$post = get_post();
?>
<div class="s172-shellbox s172-folio s172-folio-<?php echo esc_attr($view['view']); ?>">
    <?php echo s172_page_head($view['title'], $view['lead']); ?>
    <div class="s172-folio-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s172_tail') && trim($post->post_content) !== '') : ?>
        <div class="s172-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
