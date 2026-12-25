<?php
defined('ABSPATH') || exit;
$ctx = utmw_ctx();
get_header();
?>
<div class="utmw-shellbox utmw-mesh">
    <div class="utmw-flow">
        <?php echo utmw_page_top(array(array(UTMW_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], utmw_seo_text('trends', 'short')); ?>
        <section class="utmw-frame"><?php echo utmw_mk_trends_table(); ?></section>
        <div class="utmw-offence">
            <?php foreach (utmw_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="utmw-frame"><header class="utmw-frame-titlebar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="utmw-frame-core"><ol class="utmw-toplist"><?php foreach ($s['attack'] as $t) : ?><li><?php echo utmw_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo utmw_intro('trends'); ?>
    </div>
    <aside class="utmw-colbox"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
