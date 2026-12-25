<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array(NCP_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], ncp_seo_text('videos', 'short')); ?>
        <?php $v = ncp_mk_videos(); ?>
        <?php echo $v['news'] ? ncp_card('Bản tin mới nhất', ncp_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo ncp_card($list['title'], ncp_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo ncp_intro('videos'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
