<?php
defined('ABSPATH') || exit;
$ctx = kzng_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzng-casing">
    <?php echo kzng_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzng_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzng-sheet"><?php echo kzng_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzng-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kzng_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzng-tourneycard" href="<?php echo esc_url(kzng_league_url($f)); ?>">
                    <?php echo kzng_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzng_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
