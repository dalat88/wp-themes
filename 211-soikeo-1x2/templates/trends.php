<?php
defined('ABSPATH') || exit;
$ctx = skmw_ctx();
get_header();
?>
<div class="skmw-shellbox skmw-matrix">
    <div class="skmw-listfeed">
        <?php echo skmw_page_top(array(array(SKMW_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skmw_seo_text('trends', 'short')); ?>
        <section class="skmw-frame"><?php echo skmw_mk_trends_table(); ?></section>
        <div class="skmw-pressure">
            <?php foreach (skmw_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skmw-frame"><header class="skmw-frame-toprow"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skmw-frame-middle"><ol class="skmw-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skmw_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skmw_intro('trends'); ?>
    </div>
    <aside class="skmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
