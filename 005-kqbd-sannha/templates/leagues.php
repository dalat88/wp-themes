<?php
defined('ABSPATH') || exit;
$ctx = kzcn_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="kzcn-envelope">
    <?php echo kzcn_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . kzcn_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="kzcn-compartment"><?php echo kzcn_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="kzcn-leaguemesh" aria-label="Giải đấu nổi bật">
            <?php foreach (kzcn_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="kzcn-cupcard" href="<?php echo esc_url(kzcn_league_url($f)); ?>">
                    <?php echo kzcn_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo kzcn_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
