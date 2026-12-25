<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array(SKDC_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skdc_seo_text('videos', 'short')); ?>
        <?php $v = skdc_mk_videos(); ?>
        <?php echo $v['news'] ? skdc_card('Bản tin mới nhất', skdc_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skdc_card($list['title'], skdc_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skdc_intro('videos'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
