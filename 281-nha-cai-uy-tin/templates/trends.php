<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-casing nct-matrix">
    <div class="nct-roll">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('trends', 'short')); ?>
        <section class="nct-tray"><?php echo nct_mk_trends_table(); ?></section>
        <div class="nct-assault">
            <?php foreach (nct_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="nct-tray"><header class="nct-tray-caption"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="nct-tray-inner"><ol class="nct-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo nct_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo nct_intro('trends'); ?>
    </div>
    <aside class="nct-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
