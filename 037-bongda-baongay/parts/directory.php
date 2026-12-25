<?php
defined('ABSPATH') || exit;
$bzba_link = ($args['link'] ?? 'league') === 'standings' ? 'bzba_standings_url' : 'bzba_league_url';
$bzba_groups = bzba_by_country($args['leagues'] ?? array());
if (!$bzba_groups) {
    return;
}
?>
<section class="bzba-module bzba-nations" data-directory>
    <header class="bzba-module-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bzba-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bzba_icon('search'); ?>
            <input type="search" id="bzba-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bzba-module-core bzba-nations-groups">
        <?php foreach ($bzba_groups as $g) : ?>
            <details class="bzba-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bzba_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bzba_link($l)); ?>"><?php echo bzba_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bzba-nations-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bzba-countrybox" data-cpop aria-labelledby="bzba-ctrypop-title">
        <header class="bzba-countrybox-toprow">
            <span class="bzba-countrybox-ensign" data-cpop-flag></span>
            <div><h3 id="bzba-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bzba-countrybox-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bzba-countrybox-lineup" data-cpop-list></ul>
    </dialog>
</section>
