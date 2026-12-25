<?php
defined('ABSPATH') || exit;
$ctx = tll_ctx();
get_header();
?>
<div class="tll-holder tll-mesh">
    <div class="tll-listfeed">
        <?php echo tll_page_top(array(array(TLL_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], tll_seo_text('videos', 'short')); ?>
        <?php $v = tll_mk_videos(); ?>
        <?php echo $v['news'] ? tll_card('Bản tin mới nhất', tll_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo tll_card($list['title'], tll_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo tll_intro('videos'); ?>
    </div>
    <aside class="tll-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
