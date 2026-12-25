<?php
defined('ABSPATH') || exit;
$ctx = skb_ctx();
get_header();
?>
<div class="skb-casing skb-gridbox">
    <div class="skb-channel">
        <?php echo skb_page_top(array(array(SKB_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skb_seo_text('videos', 'short')); ?>
        <?php $v = skb_mk_videos(); ?>
        <?php echo $v['news'] ? skb_card('Bản tin mới nhất', skb_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skb_card($list['title'], skb_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skb_intro('videos'); ?>
    </div>
    <aside class="skb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
