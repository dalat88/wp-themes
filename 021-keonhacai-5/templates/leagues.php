<?php
defined('ABSPATH') || exit;
$ctx = kna_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kna-envelope">
    <?php echo kna_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kna_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kna-sheet"><?php echo kna_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kna-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kna_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kna-tourneycard" href="<?php echo esc_url(kna_league_url($f)); ?>">
                    <?php echo kna_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kna_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
