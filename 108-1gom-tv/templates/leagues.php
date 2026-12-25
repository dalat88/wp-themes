<?php
defined('ABSPATH') || exit;
$ctx = gotv_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="gotv-container">
    <?php echo gotv_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . gotv_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="gotv-bay"><?php echo gotv_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="gotv-compgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (gotv_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="gotv-compcard" href="<?php echo esc_url(gotv_league_url($f)); ?>">
                    <?php echo gotv_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo gotv_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
