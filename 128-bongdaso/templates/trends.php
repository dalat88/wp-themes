<?php
defined('ABSPATH') || exit;
$ctx = bds_ctx();
get_header();
?>
<div class="bds-holder bds-mosaic">
    <div class="bds-flow">
        <?php echo bds_page_top(array(array(BDS_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], bds_seo_text('trends', 'short')); ?>
        <section class="bds-pane"><?php echo bds_mk_trends_table(); ?></section>
        <div class="bds-assault">
            <?php foreach (bds_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="bds-pane"><header class="bds-pane-header"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="bds-pane-core"><ol class="bds-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo bds_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo bds_intro('trends'); ?>
    </div>
    <aside class="bds-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
