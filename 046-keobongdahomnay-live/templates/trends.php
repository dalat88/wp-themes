<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
get_header();
?>
<div class="kbl-shellbox kbl-mesh">
    <div class="kbl-flow">
        <?php echo kbl_page_top(array(array(KBL_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], kbl_seo_text('trends', 'short')); ?>
        <section class="kbl-tray"><?php echo kbl_mk_trends_table(); ?></section>
        <div class="kbl-assault">
            <?php foreach (kbl_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="kbl-tray"><header class="kbl-tray-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="kbl-tray-core"><ol class="kbl-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo kbl_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo kbl_intro('trends'); ?>
    </div>
    <aside class="kbl-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
