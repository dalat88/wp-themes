<?php
defined('ABSPATH') || exit;
$ctx = xlc_ctx();
get_header();
?>
<div class="xlc-casing xlc-gridbox">
    <div class="xlc-channel">
        <?php echo xlc_page_top(array(array(XLC_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], xlc_seo_text('trends', 'short')); ?>
        <section class="xlc-compartment"><?php echo xlc_mk_trends_table(); ?></section>
        <div class="xlc-threat">
            <?php foreach (xlc_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="xlc-compartment"><header class="xlc-compartment-caption"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="xlc-compartment-bulk"><ol class="xlc-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo xlc_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo xlc_intro('trends'); ?>
    </div>
    <aside class="xlc-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
