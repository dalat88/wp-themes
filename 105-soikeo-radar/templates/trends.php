<?php
defined('ABSPATH') || exit;
$ctx = skra_ctx();
get_header();
?>
<div class="skra-outer skra-lattice">
    <div class="skra-newsline">
        <?php echo skra_page_top(array(array(SKRA_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skra_seo_text('trends', 'short')); ?>
        <section class="skra-tray"><?php echo skra_mk_trends_table(); ?></section>
        <div class="skra-assault">
            <?php foreach (skra_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skra-tray"><header class="skra-tray-upperbar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skra-tray-bulk"><ol class="skra-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skra_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skra_intro('trends'); ?>
    </div>
    <aside class="skra-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
