<?php
defined('ABSPATH') || exit;
$skgd_link = ($args['link'] ?? 'league') === 'standings' ? 'skgd_standings_url' : 'skgd_league_url';
$skgd_groups = skgd_by_country($args['leagues'] ?? array());
if (!$skgd_groups) {
    return;
}
?>
<section class="skgd-tray skgd-lands" data-directory>
    <header class="skgd-tray-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skgd-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skgd_icon('search'); ?>
            <input type="search" id="skgd-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skgd-tray-middle skgd-lands-groups">
        <?php foreach ($skgd_groups as $g) : ?>
            <details class="skgd-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skgd_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skgd_link($l)); ?>"><?php echo skgd_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skgd-lands-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skgd-regionpop" data-cpop aria-labelledby="skgd-ctrypop-title">
        <header class="skgd-regionpop-frontline">
            <span class="skgd-regionpop-pennant" data-cpop-flag></span>
            <div><h3 id="skgd-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skgd-regionpop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skgd-regionpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
