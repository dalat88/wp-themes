<?php
defined('ABSPATH') || exit;
$ctx = skgd_ctx();
get_header();
?>
<div class="skgd-shellbox skgd-lattice">
    <div class="skgd-flow">
        <?php echo skgd_page_top(array(array(SKGD_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skgd_seo_text('trends', 'short')); ?>
        <section class="skgd-tray"><?php echo skgd_mk_trends_table(); ?></section>
        <div class="skgd-assault">
            <?php foreach (skgd_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skgd-tray"><header class="skgd-tray-frontline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skgd-tray-middle"><ol class="skgd-leaders"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skgd_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skgd_intro('trends'); ?>
    </div>
    <aside class="skgd-lane"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
