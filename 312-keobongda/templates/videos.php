<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
get_header();
?>
<div class="kbo-outer kbo-matrix">
    <div class="kbo-channel">
        <?php echo kbo_page_top(array(array(KBO_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], kbo_seo_text('videos', 'short')); ?>
        <?php $v = kbo_mk_videos(); ?>
        <?php echo $v['news'] ? kbo_card('Bản tin mới nhất', kbo_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo kbo_card($list['title'], kbo_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo kbo_intro('videos'); ?>
    </div>
    <aside class="kbo-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
