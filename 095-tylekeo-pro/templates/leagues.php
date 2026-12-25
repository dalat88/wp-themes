<?php
defined('ABSPATH') || exit;
$ctx = tlp_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tlp-container">
    <?php echo tlp_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tlp_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tlp-pane"><?php echo tlp_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tlp-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (tlp_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tlp-leaguebox" href="<?php echo esc_url(tlp_league_url($f)); ?>">
                    <?php echo tlp_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tlp_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
