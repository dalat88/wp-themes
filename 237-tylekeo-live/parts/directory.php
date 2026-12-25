<?php
defined('ABSPATH') || exit;
$tll_link = ($args['link'] ?? 'league') === 'standings' ? 'tll_standings_url' : 'tll_league_url';
$tll_groups = tll_by_country($args['leagues'] ?? array());
if (!$tll_groups) {
    return;
}
?>
<section class="tll-slab tll-countries" data-directory>
    <header class="tll-slab-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tll-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tll_icon('search'); ?>
            <input type="search" id="tll-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tll-slab-middle tll-countries-groups">
        <?php foreach ($tll_groups as $g) : ?>
            <details class="tll-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tll_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tll_link($l)); ?>"><?php echo tll_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tll-countries-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tll-areapop" data-cpop aria-labelledby="tll-ctrypop-title">
        <header class="tll-areapop-upperbar">
            <span class="tll-areapop-standard" data-cpop-flag></span>
            <div><h3 id="tll-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tll-areapop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tll-areapop-lineup" data-cpop-list></ul>
    </dialog>
</section>
