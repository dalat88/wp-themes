<?php
defined('ABSPATH') || exit;
$ctx = skn_ctx();
get_header();
?>
<div class="skn-envelope skn-matrix">
    <div class="skn-newsline">
        <?php echo skn_page_top(array(array(SKN_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skn_seo_text('trends', 'short')); ?>
        <section class="skn-module"><?php echo skn_mk_trends_table(); ?></section>
        <div class="skn-pressure">
            <?php foreach (skn_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skn-module"><header class="skn-module-toprow"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skn-module-inner"><ol class="skn-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skn_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skn_intro('trends'); ?>
    </div>
    <aside class="skn-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
