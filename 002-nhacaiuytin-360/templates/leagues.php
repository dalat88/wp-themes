<?php
defined('ABSPATH') || exit;
$ctx = utts_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="utts-envelope">
    <?php echo utts_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . utts_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="utts-slab"><?php echo utts_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="utts-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (utts_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="utts-tourneycard" href="<?php echo esc_url(utts_league_url($f)); ?>">
                    <?php echo utts_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo utts_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
