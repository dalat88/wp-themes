<?php
defined('ABSPATH') || exit;
$ctx = utng_ctx();
get_header();
?>
<div class="utng-outer utng-gridbox">
    <div class="utng-newsline">
        <?php echo utng_page_top(array(array(UTNG_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utng_seo_text('trends', 'short')); ?>
        <section class="utng-tray"><?php echo utng_mk_trends_table(); ?></section>
        <div class="utng-forwardplay">
            <?php foreach (utng_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utng-tray"><header class="utng-tray-topline"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utng-tray-core"><ol class="utng-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utng_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utng_intro('trends'); ?>
    </div>
    <aside class="utng-pillar"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
