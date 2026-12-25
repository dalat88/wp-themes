<?php
defined('ABSPATH') || exit;
$ctx = kzhn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzhn-envelope">
    <?php echo kzhn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzhn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzhn-bay"><?php echo kzhn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzhn-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kzhn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzhn-divisioncard" href="<?php echo esc_url(kzhn_league_url($f)); ?>">
                    <?php echo kzhn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzhn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
