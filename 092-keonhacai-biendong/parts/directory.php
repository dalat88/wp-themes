<?php
defined('ABSPATH') || exit;
$knbd_link = ($args['link'] ?? 'league') === 'standings' ? 'knbd_standings_url' : 'knbd_league_url';
$knbd_groups = knbd_by_country($args['leagues'] ?? array());
if (!$knbd_groups) {
    return;
}
?>
<section class="knbd-module knbd-nations" data-directory>
    <header class="knbd-module-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knbd-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knbd_icon('search'); ?>
            <input type="search" id="knbd-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knbd-module-inner knbd-nations-groups">
        <?php foreach ($knbd_groups as $g) : ?>
            <details class="knbd-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knbd_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knbd_link($l)); ?>"><?php echo knbd_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knbd-nations-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knbd-areapop" data-cpop aria-labelledby="knbd-ctrypop-title">
        <header class="knbd-areapop-crown">
            <span class="knbd-areapop-ensign" data-cpop-flag></span>
            <div><h3 id="knbd-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knbd-areapop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knbd-areapop-stack" data-cpop-list></ul>
    </dialog>
</section>
