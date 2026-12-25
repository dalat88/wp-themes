<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
get_header();
?>
<div class="xlt-holder xlt-mosaic">
    <div class="xlt-flow">
        <?php echo xlt_page_top(array(array(XLT_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], xlt_seo_text('videos', 'short')); ?>
        <?php $v = xlt_mk_videos(); ?>
        <?php echo $v['news'] ? xlt_card('Bản tin mới nhất', xlt_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo xlt_card($list['title'], xlt_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo xlt_intro('videos'); ?>
    </div>
    <aside class="xlt-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
