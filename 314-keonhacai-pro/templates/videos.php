<?php
defined('ABSPATH') || exit;
$ctx = knp_ctx();
get_header();
?>
<div class="knp-shellbox knp-gridbox">
    <div class="knp-channel">
        <?php echo knp_page_top(array(array(KNP_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], knp_seo_text('videos', 'short')); ?>
        <?php $v = knp_mk_videos(); ?>
        <?php echo $v['news'] ? knp_card('Bản tin mới nhất', knp_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo knp_card($list['title'], knp_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo knp_intro('videos'); ?>
    </div>
    <aside class="knp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
