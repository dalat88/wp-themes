<?php
defined('ABSPATH') || exit;
$ctx = kbo_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kbo-shellbox">
    <?php echo kbo_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kbo_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kbo-unit"><?php echo kbo_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kbo-cupgrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kbo_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kbo-compcard" href="<?php echo esc_url(kbo_league_url($f)); ?>">
                    <?php echo kbo_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kbo_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
