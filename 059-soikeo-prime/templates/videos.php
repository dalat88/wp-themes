<?php
defined('ABSPATH') || exit;
$ctx = skpr_ctx();
get_header();
?>
<div class="skpr-shellbox skpr-layout">
    <div class="skpr-newsline">
        <?php echo skpr_page_top(array(array(SKPR_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skpr_seo_text('videos', 'short')); ?>
        <?php $v = skpr_mk_videos(); ?>
        <?php echo $v['news'] ? skpr_card('Bản tin mới nhất', skpr_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skpr_card($list['title'], skpr_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skpr_intro('videos'); ?>
    </div>
    <aside class="skpr-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
