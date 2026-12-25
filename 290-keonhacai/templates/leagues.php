<?php
defined('ABSPATH') || exit;
$ctx = knc_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knc-shellbox">
    <?php echo knc_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knc_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knc-compartment"><?php echo knc_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knc-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knc_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knc-divisioncard" href="<?php echo esc_url(knc_league_url($f)); ?>">
                    <?php echo knc_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knc_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
