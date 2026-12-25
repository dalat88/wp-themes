<?php
defined('ABSPATH') || exit;
$ctx = tlk_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="tlk-holder">
    <?php echo tlk_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . tlk_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="tlk-tray"><?php echo tlk_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="tlk-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (tlk_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="tlk-divisioncard" href="<?php echo esc_url(tlk_league_url($f)); ?>">
                    <?php echo tlk_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo tlk_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
