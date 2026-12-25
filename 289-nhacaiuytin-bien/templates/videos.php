<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array(UTBI_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utbi_seo_text('videos', 'short')); ?>
        <?php $v = utbi_mk_videos(); ?>
        <?php echo $v['news'] ? utbi_card('Bản tin mới nhất', utbi_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utbi_card($list['title'], utbi_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utbi_intro('videos'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
