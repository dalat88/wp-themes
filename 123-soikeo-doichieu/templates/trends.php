<?php
defined('ABSPATH') || exit;
$ctx = skdc_ctx();
get_header();
?>
<div class="skdc-outer skdc-mesh">
    <div class="skdc-flow">
        <?php echo skdc_page_top(array(array(SKDC_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skdc_seo_text('trends', 'short')); ?>
        <section class="skdc-compartment"><?php echo skdc_mk_trends_table(); ?></section>
        <div class="skdc-threat">
            <?php foreach (skdc_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skdc-compartment"><header class="skdc-compartment-upperbar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skdc-compartment-bulk"><ol class="skdc-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skdc_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skdc_intro('trends'); ?>
    </div>
    <aside class="skdc-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
