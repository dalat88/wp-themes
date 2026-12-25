<?php
defined('ABSPATH') || exit;
$ctx = knts_ctx();
$catalog = $ctx['data'];
get_header();
?>
<div class="knts-outer">
    <?php echo knts_page_top(array(array('Giải đấu')), 'Giải đấu bóng đá', count($catalog) . ' giải đấu. ' . knts_seo_text('leagues', 'short')); ?>
    <?php if (!$catalog) : ?>
        <section class="knts-shelf"><?php echo knts_empty('Nguồn dữ liệu tạm thời gián đoạn.'); ?></section>
    <?php else : ?>
        <section class="knts-leaguewall" aria-label="Giải đấu nổi bật">
            <?php foreach (knts_featured() as $id => $f) :
                $l = $catalog[$id] ?? $f; ?>
                <a class="knts-tourneycard" href="<?php echo esc_url(knts_league_url($f)); ?>">
                    <?php echo knts_img('leagues', $id, 'Logo ' . $f['name'], 56); ?>
                    <strong><?php echo esc_html($f['name']); ?></strong>
                    <small><?php echo esc_html(($l['country'] ?? '') === 'World' ? 'Quốc tế' : ($l['country_vi'] ?? '')); ?></small>
                </a>
            <?php endforeach; ?>
        </section>
        <?php get_template_part('parts/directory', null, array('leagues' => $catalog, 'title' => 'Giải đấu theo quốc gia')); ?>
        <?php echo knts_intro('leagues'); ?>
    <?php endif; ?>
</div>
<?php
get_footer();
