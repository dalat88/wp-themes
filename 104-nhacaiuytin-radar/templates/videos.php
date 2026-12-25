<?php
defined('ABSPATH') || exit;
$ctx = utra_ctx();
get_header();
?>
<div class="utra-holder utra-mesh">
    <div class="utra-newsline">
        <?php echo utra_page_top(array(array(UTRA_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utra_seo_text('videos', 'short')); ?>
        <?php $v = utra_mk_videos(); ?>
        <?php echo $v['news'] ? utra_card('Bản tin mới nhất', utra_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utra_card($list['title'], utra_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utra_intro('videos'); ?>
    </div>
    <aside class="utra-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
