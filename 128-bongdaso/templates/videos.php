<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array(BDS_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], bds_seo_text('videos', 'short')); ?>
        <?php $v = bds_mk_videos(); ?>
        <?php echo $v['news'] ? bds_card('Bản tin mới nhất', bds_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo bds_card($list['title'], bds_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo bds_intro('videos'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
