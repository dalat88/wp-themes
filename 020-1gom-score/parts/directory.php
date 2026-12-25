<?php
defined('ABSPATH') || exit;
$gosc_link = ($args['link'] ?? 'league') === 'standings' ? 'gosc_standings_url' : 'gosc_league_url';
$gosc_groups = gosc_by_country($args['leagues'] ?? array());
if (!$gosc_groups) {
    return;
}
?>
<section class="gosc-unit gosc-worldmap" data-directory>
    <header class="gosc-unit-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gosc-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gosc_icon('search'); ?>
            <input type="search" id="gosc-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gosc-unit-bulk gosc-worldmap-groups">
        <?php foreach ($gosc_groups as $g) : ?>
            <details class="gosc-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gosc_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gosc_link($l)); ?>"><?php echo gosc_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gosc-worldmap-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gosc-nationpop" data-cpop aria-labelledby="gosc-ctrypop-title">
        <header class="gosc-nationpop-toprow">
            <span class="gosc-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="gosc-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gosc-nationpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gosc-nationpop-items" data-cpop-list></ul>
    </dialog>
</section>
