<?php
defined('ABSPATH') || exit;
$ctx = ncb_ctx();
get_header();
?>
<div class="ncb-holder ncb-gridbox">
    <div class="ncb-channel">
        <?php echo ncb_page_top(array(array(NCB_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], ncb_seo_text('trends', 'short')); ?>
        <section class="ncb-unit"><?php echo ncb_mk_trends_table(); ?></section>
        <div class="ncb-assault">
            <?php foreach (ncb_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="ncb-unit"><header class="ncb-unit-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="ncb-unit-content"><ol class="ncb-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo ncb_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo ncb_intro('trends'); ?>
    </div>
    <aside class="ncb-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
