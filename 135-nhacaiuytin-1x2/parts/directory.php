<?php
defined('ABSPATH') || exit;
$utmw_link = ($args['link'] ?? 'league') === 'standings' ? 'utmw_standings_url' : 'utmw_league_url';
$utmw_groups = utmw_by_country($args['leagues'] ?? array());
if (!$utmw_groups) {
    return;
}
?>
<section class="utmw-frame utmw-worldmap" data-directory>
    <header class="utmw-frame-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utmw-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utmw_icon('search'); ?>
            <input type="search" id="utmw-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utmw-frame-core utmw-worldmap-groups">
        <?php foreach ($utmw_groups as $g) : ?>
            <details class="utmw-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utmw_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utmw_link($l)); ?>"><?php echo utmw_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utmw-worldmap-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utmw-nationbox" data-cpop aria-labelledby="utmw-ctrypop-title">
        <header class="utmw-nationbox-titlebar">
            <span class="utmw-nationbox-ensign" data-cpop-flag></span>
            <div><h3 id="utmw-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utmw-nationbox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utmw-nationbox-lineup" data-cpop-list></ul>
    </dialog>
</section>
