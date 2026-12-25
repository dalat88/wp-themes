<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('videos', 'short')); ?>
        <?php $v = ccb_mk_videos(); ?>
        <?php echo $v['news'] ? ccb_card('Bản tin mới nhất', ccb_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo ccb_card($list['title'], ccb_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo ccb_intro('videos'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
