<?php
defined('ABSPATH') || exit;
$ctx = utgd_ctx();
get_header();
?>
<div class="utgd-container utgd-mesh">
    <div class="utgd-flow">
        <?php echo utgd_page_top(array(array(UTGD_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utgd_seo_text('videos', 'short')); ?>
        <?php $v = utgd_mk_videos(); ?>
        <?php echo $v['news'] ? utgd_card('Bản tin mới nhất', utgd_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utgd_card($list['title'], utgd_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utgd_intro('videos'); ?>
    </div>
    <aside class="utgd-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
