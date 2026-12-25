<?php
defined('ABSPATH') || exit;
$ctx = utbi_ctx();
get_header();
?>
<div class="utbi-casing utbi-mesh">
    <div class="utbi-roll">
        <?php echo utbi_page_top(array(array(UTBI_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utbi_seo_text('trends', 'short')); ?>
        <section class="utbi-compartment"><?php echo utbi_mk_trends_table(); ?></section>
        <div class="utbi-push">
            <?php foreach (utbi_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utbi-compartment"><header class="utbi-compartment-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utbi-compartment-core"><ol class="utbi-topset"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utbi_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utbi_intro('trends'); ?>
    </div>
    <aside class="utbi-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
