<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array(SKVD_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skvd_seo_text('videos', 'short')); ?>
        <?php $v = skvd_mk_videos(); ?>
        <?php echo $v['news'] ? skvd_card('Bản tin mới nhất', skvd_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skvd_card($list['title'], skvd_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skvd_intro('videos'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
