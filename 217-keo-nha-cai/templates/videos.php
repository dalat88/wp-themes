<?php
defined('ABSPATH') || exit;
$ctx = knk_ctx();
get_header();
?>
<div class="knk-holder knk-layout">
    <div class="knk-listfeed">
        <?php echo knk_page_top(array(array(KNK_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], knk_seo_text('videos', 'short')); ?>
        <?php $v = knk_mk_videos(); ?>
        <?php echo $v['news'] ? knk_card('Bản tin mới nhất', knk_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo knk_card($list['title'], knk_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo knk_intro('videos'); ?>
    </div>
    <aside class="knk-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
