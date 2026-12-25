<?php
defined('ABSPATH') || exit;
$ctx = utlv_ctx();
get_header();
?>
<div class="utlv-container utlv-mosaic">
    <div class="utlv-flow">
        <?php echo utlv_page_top(array(array(UTLV_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utlv_seo_text('videos', 'short')); ?>
        <?php $v = utlv_mk_videos(); ?>
        <?php echo $v['news'] ? utlv_card('Bản tin mới nhất', utlv_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utlv_card($list['title'], utlv_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utlv_intro('videos'); ?>
    </div>
    <aside class="utlv-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
