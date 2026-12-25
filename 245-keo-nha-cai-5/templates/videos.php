<?php
defined('ABSPATH') || exit;
$ctx = kni_ctx();
get_header();
?>
<div class="kni-envelope kni-lattice">
    <div class="kni-roll">
        <?php echo kni_page_top(array(array(KNI_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], kni_seo_text('videos', 'short')); ?>
        <?php $v = kni_mk_videos(); ?>
        <?php echo $v['news'] ? kni_card('Bản tin mới nhất', kni_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo kni_card($list['title'], kni_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo kni_intro('videos'); ?>
    </div>
    <aside class="kni-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
