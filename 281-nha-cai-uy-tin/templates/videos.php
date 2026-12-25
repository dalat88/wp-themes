<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('videos', 'short')); ?>
        <?php $v = nct_mk_videos(); ?>
        <?php echo $v['news'] ? nct_card('Bản tin mới nhất', nct_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo nct_card($list['title'], nct_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo nct_intro('videos'); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
