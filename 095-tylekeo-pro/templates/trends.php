<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
get_header();
?>
<div class="tlp-container tlp-lattice">
    <div class="tlp-newsline">
        <?php echo tlp_page_top(array(array(TLP_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tlp_seo_text('trends', 'short')); ?>
        <section class="tlp-pane"><?php echo tlp_mk_trends_table(); ?></section>
        <div class="tlp-assault">
            <?php foreach (tlp_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tlp-pane"><header class="tlp-pane-toprow"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tlp-pane-inner"><ol class="tlp-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tlp_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tlp_intro('trends'); ?>
    </div>
    <aside class="tlp-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
