<?php
defined('ABSPATH') || exit;
$ctx = nwg_ctx();
get_header();
?>
<div class="nwg-shellbox nwg-layout">
    <div class="nwg-listfeed">
        <?php echo nwg_page_top(array(array(NWG_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], nwg_seo_text('trends', 'short')); ?>
        <section class="nwg-shelf"><?php echo nwg_mk_trends_table(); ?></section>
        <div class="nwg-assault">
            <?php foreach (nwg_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="nwg-shelf"><header class="nwg-shelf-upperbar"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="nwg-shelf-middle"><ol class="nwg-bests"><?php foreach ($s['attack'] as $t) : ?><li><?php echo nwg_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo nwg_intro('trends'); ?>
    </div>
    <aside class="nwg-column"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
