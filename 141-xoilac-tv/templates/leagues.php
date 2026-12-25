<?php
defined('ABSPATH') || exit;
$ctx = xlt_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="xlt-holder">
    <?php echo xlt_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . xlt_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="xlt-shelf"><?php echo xlt_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="xlt-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (xlt_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="xlt-tourneycard" href="<?php echo esc_url(xlt_league_url($f)); ?>">
                    <?php echo xlt_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo xlt_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
