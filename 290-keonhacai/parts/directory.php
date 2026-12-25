<?php
defined('ABSPATH') || exit;
$knc_link = ($args['link'] ?? 'league') === 'standings' ? 'knc_standings_url' : 'knc_league_url';
$knc_groups = knc_by_country($args['leagues'] ?? array());
if (!$knc_groups) {
    return;
}
?>
<section class="knc-compartment knc-countries" data-directory>
    <header class="knc-compartment-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knc-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knc_icon('search'); ?>
            <input type="search" id="knc-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knc-compartment-content knc-countries-groups">
        <?php foreach ($knc_groups as $g) : ?>
            <details class="knc-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knc_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knc_link($l)); ?>"><?php echo knc_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knc-countries-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knc-nationbox" data-cpop aria-labelledby="knc-ctrypop-title">
        <header class="knc-nationbox-crown">
            <span class="knc-nationbox-standard" data-cpop-flag></span>
            <div><h3 id="knc-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knc-nationbox-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knc-nationbox-roster" data-cpop-list></ul>
    </dialog>
</section>
