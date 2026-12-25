<?php
defined('ABSPATH') || exit;
$ctx = skkq_ctx();
get_header();
?>
<div class="skkq-envelope skkq-mosaic">
    <div class="skkq-listfeed">
        <?php echo skkq_page_top(array(array(SKKQ_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], skkq_seo_text('videos', 'short')); ?>
        <?php $v = skkq_mk_videos(); ?>
        <?php echo $v['news'] ? skkq_card('Bản tin mới nhất', skkq_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo skkq_card($list['title'], skkq_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo skkq_intro('videos'); ?>
    </div>
    <aside class="skkq-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
