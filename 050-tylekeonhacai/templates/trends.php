<?php
defined('ABSPATH') || exit;
$ctx = tln_ctx();
get_header();
?>
<div class="tln-outer tln-lattice">
    <div class="tln-flow">
        <?php echo tln_page_top(array(array(TLN_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], tln_seo_text('trends', 'short')); ?>
        <section class="tln-tray"><?php echo tln_mk_trends_table(); ?></section>
        <div class="tln-pressure">
            <?php foreach (tln_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="tln-tray"><header class="tln-tray-heading"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="tln-tray-content"><ol class="tln-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo tln_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo tln_intro('trends'); ?>
    </div>
    <aside class="tln-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
