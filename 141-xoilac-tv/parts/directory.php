<?php
defined('ABSPATH') || exit;
$xlt_link = ($args['link'] ?? 'league') === 'standings' ? 'xlt_standings_url' : 'xlt_league_url';
$xlt_groups = xlt_by_country($args['leagues'] ?? array());
if (!$xlt_groups) {
    return;
}
?>
<section class="xlt-shelf xlt-worldmap" data-directory>
    <header class="xlt-shelf-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="xlt-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo xlt_icon('search'); ?>
            <input type="search" id="xlt-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="xlt-shelf-bulk xlt-worldmap-groups">
        <?php foreach ($xlt_groups as $g) : ?>
            <details class="xlt-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo xlt_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($xlt_link($l)); ?>"><?php echo xlt_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="xlt-worldmap-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="xlt-nationpop" data-cpop aria-labelledby="xlt-ctrypop-title">
        <header class="xlt-nationpop-frontline">
            <span class="xlt-nationpop-ensign" data-cpop-flag></span>
            <div><h3 id="xlt-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="xlt-nationpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="xlt-nationpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
