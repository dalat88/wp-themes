<?php
defined('ABSPATH') || exit;
$ctx = knm_ctx();
get_header();
?>
<div class="knm-holder knm-mosaic">
    <div class="knm-roll">
        <?php echo knm_page_top(array(array(KNM_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], knm_seo_text('videos', 'short')); ?>
        <?php $v = knm_mk_videos(); ?>
        <?php echo $v['news'] ? knm_card('Bản tin mới nhất', knm_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo knm_card($list['title'], knm_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo knm_intro('videos'); ?>
    </div>
    <aside class="knm-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
