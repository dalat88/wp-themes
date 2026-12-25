<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array(NCB_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], ncb_seo_text('videos', 'short')); ?>
        <?php $v = ncb_mk_videos(); ?>
        <?php echo $v['news'] ? ncb_card('Bản tin mới nhất', ncb_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo ncb_card($list['title'], ncb_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo ncb_intro('videos'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
