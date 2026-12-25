<?php
defined('ABSPATH') || exit;
$ctx = kbh_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kbh-envelope">
    <?php echo kbh_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kbh_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kbh-module"><?php echo kbh_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kbh-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (kbh_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kbh-compcard" href="<?php echo esc_url(kbh_league_url($f)); ?>">
                    <?php echo kbh_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kbh_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
