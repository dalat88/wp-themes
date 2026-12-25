<?php
defined('ABSPATH') || exit;
$ctx = mcn_ctx();
get_header();
?>
<div class="mcn-envelope mcn-mosaic">
    <div class="mcn-listfeed">
        <?php echo mcn_page_top(array(array(MCN_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], mcn_seo_text('videos', 'short')); ?>
        <?php $v = mcn_mk_videos(); ?>
        <?php echo $v['news'] ? mcn_card('Bản tin mới nhất', mcn_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo mcn_card($list['title'], mcn_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo mcn_intro('videos'); ?>
    </div>
    <aside class="mcn-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
