<?php
defined('ABSPATH') || exit;
$ctx = ccb_ctx();
get_header();
?>
<div class="ccb-container ccb-matrix">
    <div class="ccb-newsline">
        <?php echo ccb_page_top(array(array(CCB_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], ccb_seo_text('trends', 'short')); ?>
        <section class="ccb-pane"><?php echo ccb_mk_trends_table(); ?></section>
        <div class="ccb-offence">
            <?php foreach (ccb_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="ccb-pane"><header class="ccb-pane-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="ccb-pane-bulk"><ol class="ccb-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo ccb_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo ccb_intro('trends'); ?>
    </div>
    <aside class="ccb-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
