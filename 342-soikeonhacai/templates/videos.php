<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array(SKN_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skn_seo_text('videos', 'short')); ?>
        <?php $v = skn_mk_videos(); ?>
        <?php echo $v['news'] ? skn_card('Bản tin mới nhất', skn_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skn_card($list['title'], skn_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skn_intro('videos'); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
