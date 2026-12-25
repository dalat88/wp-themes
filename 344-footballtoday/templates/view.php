<?php
defined('ABSPATH') || exit;

$view = s218_view();
$post = get_post();
?>
<div class="s218-holder s218-document s218-document-<?php echo esc_attr($view['view']); ?>">
    <?php echo s218_page_head($view['title'], $view['lead']); ?>
    <div class="s218-document-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s218_tail') && trim($post->post_content) !== '') : ?>
        <div class="s218-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
