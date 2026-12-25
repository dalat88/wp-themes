<?php
defined('ABSPATH') || exit;
$ctx = utdc_ctx();
get_header();
?>
<div class="utdc-holder utdc-layout">
    <div class="utdc-flow">
        <?php echo utdc_page_top(array(array(UTDC_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utdc_seo_text('videos', 'short')); ?>
        <?php $v = utdc_mk_videos(); ?>
        <?php echo $v['news'] ? utdc_card('Bản tin mới nhất', utdc_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utdc_card($list['title'], utdc_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utdc_intro('videos'); ?>
    </div>
    <aside class="utdc-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
