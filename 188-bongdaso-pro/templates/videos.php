<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array(BDP_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], bdp_seo_text('videos', 'short')); ?>
        <?php $v = bdp_mk_videos(); ?>
        <?php echo $v['news'] ? bdp_card('Bản tin mới nhất', bdp_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo bdp_card($list['title'], bdp_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo bdp_intro('videos'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
