<?php
defined('ABSPATH') || exit;
$skvd_link = ($args['link'] ?? 'league') === 'standings' ? 'skvd_standings_url' : 'skvd_league_url';
$skvd_groups = skvd_by_country($args['leagues'] ?? array());
if (!$skvd_groups) {
    return;
}
?>
<section class="skvd-section skvd-worldlist" data-directory>
    <header class="skvd-section-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skvd-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skvd_icon('search'); ?>
            <input type="search" id="skvd-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skvd-section-core skvd-worldlist-groups">
        <?php foreach ($skvd_groups as $g) : ?>
            <details class="skvd-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skvd_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skvd_link($l)); ?>"><?php echo skvd_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skvd-worldlist-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skvd-nationbox" data-cpop aria-labelledby="skvd-ctrypop-title">
        <header class="skvd-nationbox-crown">
            <span class="skvd-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="skvd-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skvd-nationbox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skvd-nationbox-roster" data-cpop-list></ul>
    </dialog>
</section>
