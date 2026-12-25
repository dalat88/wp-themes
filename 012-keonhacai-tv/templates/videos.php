<?php
defined('ABSPATH') || exit;
$ctx = knt_ctx();
get_header();
?>
<div class="knt-shellbox knt-layout">
    <div class="knt-flow">
        <?php echo knt_page_top(array(array(KNT_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], knt_seo_text('videos', 'short')); ?>
        <?php $v = knt_mk_videos(); ?>
        <?php echo $v['news'] ? knt_card('Bản tin mới nhất', knt_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo knt_card($list['title'], knt_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo knt_intro('videos'); ?>
    </div>
    <aside class="knt-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
