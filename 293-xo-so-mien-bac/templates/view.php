<?php
defined('ABSPATH') || exit;

$view = s153_view();
$post = get_post();
$boards = in_array($view['view'], array('lot-region', 'lot-day', 'lot-province'), true) && str_contains($view['html'], 's153-shrine');
?>
<div class="s153-casing s153-view s153-view-<?php echo esc_attr($view['view']); ?>">
    <?php echo s153_page_head($view['title'], $view['lead'], $boards ? s153_flip() : ''); ?>
    <div class="s153-view-body">
        <?php echo $view['html']; ?>
    </div>
    <?php if (!get_query_var('s153_tail') && trim($post->post_content) !== '') : ?>
        <div class="s153-prose"><?php the_content(); ?></div>
    <?php endif; ?>
</div>
