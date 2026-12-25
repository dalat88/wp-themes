<?php
defined('ABSPATH') || exit;
$ctx = sklv_ctx();
get_header();
?>
<div class="sklv-outer sklv-mesh">
    <div class="sklv-channel">
        <?php echo sklv_page_top(array(array(SKLV_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], sklv_seo_text('videos', 'short')); ?>
        <?php $v = sklv_mk_videos(); ?>
        <?php echo $v['news'] ? sklv_card('Bản tin mới nhất', sklv_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo sklv_card($list['title'], sklv_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo sklv_intro('videos'); ?>
    </div>
    <aside class="sklv-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
