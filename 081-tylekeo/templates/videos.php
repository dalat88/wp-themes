<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
get_header();
?>
<div class="tlk-holder tlk-matrix">
    <div class="tlk-channel">
        <?php echo tlk_page_top(array(array(TLK_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], tlk_seo_text('videos', 'short')); ?>
        <?php $v = tlk_mk_videos(); ?>
        <?php echo $v['news'] ? tlk_card('Bản tin mới nhất', tlk_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo tlk_card($list['title'], tlk_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo tlk_intro('videos'); ?>
    </div>
    <aside class="tlk-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
