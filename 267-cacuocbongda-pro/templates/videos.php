<?php
defined('ABSPATH') || exit;
$ctx = ccp_ctx();
get_header();
?>
<div class="ccp-holder ccp-matrix">
    <div class="ccp-listfeed">
        <?php echo ccp_page_top(array(array(CCP_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], ccp_seo_text('videos', 'short')); ?>
        <?php $v = ccp_mk_videos(); ?>
        <?php echo $v['news'] ? ccp_card('Bản tin mới nhất', ccp_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo ccp_card($list['title'], ccp_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo ccp_intro('videos'); ?>
    </div>
    <aside class="ccp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
