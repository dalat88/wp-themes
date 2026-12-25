<?php
defined('ABSPATH') || exit;
$ctx = nch_ctx();
get_header();
?>
<div class="nch-container nch-layout">
    <div class="nch-flow">
        <?php echo nch_page_top(array(array(NCH_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], nch_seo_text('videos', 'short')); ?>
        <?php $v = nch_mk_videos(); ?>
        <?php echo $v['news'] ? nch_card('Bản tin mới nhất', nch_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo nch_card($list['title'], nch_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo nch_intro('videos'); ?>
    </div>
    <aside class="nch-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
