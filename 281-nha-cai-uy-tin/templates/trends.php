<?php
defined('ABSPATH') || exit;
$ctx = nct_ctx();
get_header();
?>
<div class="nct-envelope nct-mesh">
    <div class="nct-channel">
        <?php echo nct_page_top(array(array(NCT_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], nct_seo_text('trends', 'short')); ?>
        <section class="nct-module"><?php echo nct_mk_trends_table(); ?></section>
        <div class="nct-assault">
            <?php foreach (nct_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="nct-module"><header class="nct-module-caption"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="nct-module-content"><ol class="nct-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo nct_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo nct_intro('trends'); ?>
    </div>
    <aside class="nct-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
