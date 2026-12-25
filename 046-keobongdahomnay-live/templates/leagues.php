<?php
defined('ABSPATH') || exit;
$ctx = kbl_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kbl-shellbox">
    <?php echo kbl_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kbl_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kbl-tray"><?php echo kbl_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kbl-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kbl_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kbl-divisioncard" href="<?php echo esc_url(kbl_league_url($f)); ?>">
                    <?php echo kbl_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kbl_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
