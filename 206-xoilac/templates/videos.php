<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array(XLC_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], xlc_seo_text('videos', 'short')); ?>
        <?php $v = xlc_mk_videos(); ?>
        <?php echo $v['news'] ? xlc_card('Bản tin mới nhất', xlc_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo xlc_card($list['title'], xlc_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo xlc_intro('videos'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
