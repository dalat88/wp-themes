<?php
defined('ABSPATH') || exit;
$ctx = utou_ctx();
get_header();
?>
<div class="utou-outer utou-layout">
    <div class="utou-flow">
        <?php echo utou_page_top(array(array(UTOU_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utou_seo_text('videos', 'short')); ?>
        <?php $v = utou_mk_videos(); ?>
        <?php echo $v['news'] ? utou_card('Bản tin mới nhất', utou_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utou_card($list['title'], utou_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utou_intro('videos'); ?>
    </div>
    <aside class="utou-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
