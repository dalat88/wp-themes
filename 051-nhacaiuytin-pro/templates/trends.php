<?php
defined('ABSPATH') || exit;
$ctx = ncp_ctx();
get_header();
?>
<div class="ncp-casing ncp-gridbox">
    <div class="ncp-listfeed">
        <?php echo ncp_page_top(array(array(NCP_SEO_PAGES['trends']['label'])), $ctx['h1'] ?? $ctx['title'], ncp_seo_text('trends', 'short')); ?>
        <section class="ncp-pane"><?php echo ncp_mk_trends_table(); ?></section>
        <div class="ncp-forwardplay">
            <?php foreach (ncp_mk_season() as $s) :
                if (!$s['attack']) {
                    continue;
                } ?>
                <section class="ncp-pane"><header class="ncp-pane-lintel"><h2>Ghi nhiều bàn nhất <small><?php echo esc_html($s['league']['short']); ?></small></h2></header>
                    <div class="ncp-pane-inner"><ol class="ncp-scorers"><?php foreach ($s['attack'] as $t) : ?><li><?php echo ncp_img('teams', $t['team']['logo'], 'Logo ' . $t['team']['name'], 20); ?><span><?php echo esc_html($t['team']['name']); ?><small><?php echo (int) $t['pl']; ?> trận</small></span><b><?php echo (int) $t['gf']; ?></b></li><?php endforeach; ?></ol></div></section>
            <?php endforeach; ?>
        </div>
        <?php echo ncp_intro('trends'); ?>
    </div>
    <aside class="ncp-stackcol"><?php get_template_part('parts/football-sidebar', null, array('side' => 'all')); ?></aside>
</div>
<?php
get_footer();
