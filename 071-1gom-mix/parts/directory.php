<?php
defined('ABSPATH') || exit;
$gomx_link = ($args['link'] ?? 'league') === 'standings' ? 'gomx_standings_url' : 'gomx_league_url';
$gomx_groups = gomx_by_country($args['leagues'] ?? array());
if (!$gomx_groups) {
    return;
}
?>
<section class="gomx-sheet gomx-countries" data-directory>
    <header class="gomx-sheet-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gomx-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gomx_icon('search'); ?>
            <input type="search" id="gomx-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gomx-sheet-inner gomx-countries-groups">
        <?php foreach ($gomx_groups as $g) : ?>
            <details class="gomx-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gomx_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gomx_link($l)); ?>"><?php echo gomx_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gomx-countries-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gomx-regionpop" data-cpop aria-labelledby="gomx-ctrypop-title">
        <header class="gomx-regionpop-capline">
            <span class="gomx-regionpop-standard" data-cpop-flag></span>
            <div><h3 id="gomx-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gomx-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gomx-regionpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
