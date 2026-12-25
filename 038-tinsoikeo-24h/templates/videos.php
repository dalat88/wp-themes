<?php
defined('ABSPATH') || exit;
$ctx = tsh_ctx();
get_header();
?>
<div class="tsh-holder tsh-matrix">
    <div class="tsh-roll">
        <?php echo tsh_page_top(array(array(TSH_SEO_PAGES['videos']['label'])), $ctx['h1'] ?? $ctx['title'], tsh_seo_text('videos', 'short')); ?>
        <?php $v = tsh_mk_videos(); ?>
        <?php echo $v['news'] ? tsh_card('Bản tin mới nhất', tsh_mk_video_grid(array_slice($v['news'], 0, 12))) : ''; ?>
        <?php foreach ($v['lists'] as $list) : ?>
            <?php echo tsh_card($list['title'], tsh_mk_video_grid(array_slice($list['videos'], 0, 4))); ?>
        <?php endforeach; ?>
        <?php echo tsh_intro('videos'); ?>
    </div>
    <aside class="tsh-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
