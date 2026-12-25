<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array(UTMW_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], utmw_seo_text('videos', 'short')); ?>
        <?php $v = utmw_mk_videos(); ?>
        <?php echo $v['news'] ? utmw_card('Bản tin mới nhất', utmw_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo utmw_card($list['title'], utmw_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo utmw_intro('videos'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
