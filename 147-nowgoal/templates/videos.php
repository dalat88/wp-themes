<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array(NWG_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], nwg_seo_text('videos', 'short')); ?>
        <?php $v = nwg_mk_videos(); ?>
        <?php echo $v['news'] ? nwg_card('Bản tin mới nhất', nwg_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo nwg_card($list['title'], nwg_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo nwg_intro('videos'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
