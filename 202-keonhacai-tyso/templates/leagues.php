<?php
defined('ABSPATH') || exit;
$ctx = knlv_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knlv-container">
    <?php echo knlv_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knlv_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knlv-shelf"><?php echo knlv_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knlv-tourneygrid" aria-label="Giải đấu nổi bật">
            <?php foreach (knlv_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knlv-tourneycard" href="<?php echo esc_url(knlv_league_url($f)); ?>">
                    <?php echo knlv_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knlv_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
