<?php
defined('ABSPATH') || exit;
$ctx = skvd_ctx();
get_header();
?>
<div class="skvd-holder skvd-gridbox">
    <div class="skvd-flow">
        <?php echo skvd_page_top(array(array(SKVD_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], skvd_seo_text('trends', 'short')); ?>
        <section class="skvd-section"><?php echo skvd_mk_trends_table(); ?></section>
        <div class="skvd-assault">
            <?php foreach (skvd_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="skvd-section"><header class="skvd-section-crown"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="skvd-section-core"><ol class="skvd-frontrunners"><?php foreach ($s['attack'] as $t) : ?><li><?php echo skvd_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo skvd_intro('trends'); ?>
    </div>
    <aside class="skvd-vertical"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
