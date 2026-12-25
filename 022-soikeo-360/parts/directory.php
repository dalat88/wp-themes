<?php
defined('ABSPATH') || exit;
$skts_link = ($args['link'] ?? 'league') === 'standings' ? 'skts_standings_url' : 'skts_league_url';
$skts_groups = skts_by_country($args['leagues'] ?? array());
if (!$skts_groups) {
    return;
}
?>
<section class="skts-slab skts-countries" data-directory>
    <header class="skts-slab-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skts-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skts_icon('search'); ?>
            <input type="search" id="skts-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skts-slab-content skts-countries-groups">
        <?php foreach ($skts_groups as $g) : ?>
            <details class="skts-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skts_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skts_link($l)); ?>"><?php echo skts_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skts-countries-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skts-nationbox" data-cpop aria-labelledby="skts-ctrypop-title">
        <header class="skts-nationbox-frontline">
            <span class="skts-nationbox-standard" data-cpop-flag></span>
            <div><h3 id="skts-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skts-nationbox-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skts-nationbox-roster" data-cpop-list></ul>
    </dialog>
</section>
