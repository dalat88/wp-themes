<?php
defined('ABSPATH') || exit;
$ctx = bdp_ctx();
get_header();
?>
<div class="bdp-holder bdp-gridbox">
    <div class="bdp-channel">
        <?php echo bdp_page_top(array(array(BDP_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], bdp_seo_text('trends', 'short')); ?>
        <section class="bdp-compartment"><?php echo bdp_mk_trends_table(); ?></section>
        <div class="bdp-offence">
            <?php foreach (bdp_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="bdp-compartment"><header class="bdp-compartment-topline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="bdp-compartment-bulk"><ol class="bdp-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo bdp_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo bdp_intro('trends'); ?>
    </div>
    <aside class="bdp-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
