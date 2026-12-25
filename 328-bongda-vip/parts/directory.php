<?php
defined('ABSPATH') || exit;
$bzvi_link = ($args['link'] ?? 'league') === 'standings' ? 'bzvi_standings_url' : 'bzvi_league_url';
$bzvi_groups = bzvi_by_country($args['leagues'] ?? array());
if (!$bzvi_groups) {
    return;
}
?>
<section class="bzvi-tray bzvi-globe" data-directory>
    <header class="bzvi-tray-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzvi-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzvi_icon('search'); ?>
            <input type="search" id="bzvi-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzvi-tray-inner bzvi-globe-groups">
        <?php foreach ($bzvi_groups as $g) : ?>
            <details class="bzvi-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzvi_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzvi_link($l)); ?>"><?php echo bzvi_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzvi-globe-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzvi-areapop" data-cpop aria-labelledby="bzvi-ctrypop-title">
        <header class="bzvi-areapop-frontline">
            <span class="bzvi-areapop-standard" data-cpop-flag></span>
            <div><h3 id="bzvi-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzvi-areapop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzvi-areapop-lineup" data-cpop-list></ul>
    </dialog>
</section>
