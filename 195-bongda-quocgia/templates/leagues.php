<?php
defined('ABSPATH') || exit;
$ctx = bzqg_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="bzqg-casing">
    <?php echo bzqg_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . bzqg_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="bzqg-section"><?php echo bzqg_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="bzqg-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (bzqg_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="bzqg-cupcard" href="<?php echo esc_url(bzqg_league_url($f)); ?>">
                    <?php echo bzqg_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo bzqg_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
