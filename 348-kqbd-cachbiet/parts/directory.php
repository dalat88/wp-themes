<?php
defined('ABSPATH') || exit;
$kzca_link = ($args['link'] ?? 'league') === 'standings' ? 'kzca_standings_url' : 'kzca_league_url';
$kzca_groups = kzca_by_country($args['leagues'] ?? array());
if (!$kzca_groups) {
    return;
}
?>
<section class="kzca-section kzca-countries" data-directory>
    <header class="kzca-section-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzca-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzca_icon('search'); ?>
            <input type="search" id="kzca-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzca-section-core kzca-countries-groups">
        <?php foreach ($kzca_groups as $g) : ?>
            <details class="kzca-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzca_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzca_link($l)); ?>"><?php echo kzca_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzca-countries-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzca-nationpop" data-cpop aria-labelledby="kzca-ctrypop-title">
        <header class="kzca-nationpop-crown">
            <span class="kzca-nationpop-flagpic" data-cpop-flag></span>
            <div><h3 id="kzca-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzca-nationpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzca-nationpop-roster" data-cpop-list></ul>
    </dialog>
</section>
