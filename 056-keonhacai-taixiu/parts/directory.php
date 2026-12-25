<?php
defined('ABSPATH') || exit;
$knou_link = ($args['link'] ?? 'league') === 'standings' ? 'knou_standings_url' : 'knou_league_url';
$knou_groups = knou_by_country($args['leagues'] ?? array());
if (!$knou_groups) {
    return;
}
?>
<section class="knou-tray knou-lands" data-directory>
    <header class="knou-tray-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knou-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knou_icon('search'); ?>
            <input type="search" id="knou-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knou-tray-content knou-lands-groups">
        <?php foreach ($knou_groups as $g) : ?>
            <details class="knou-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knou_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knou_link($l)); ?>"><?php echo knou_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knou-lands-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knou-regionpop" data-cpop aria-labelledby="knou-ctrypop-title">
        <header class="knou-regionpop-frontline">
            <span class="knou-regionpop-standard" data-cpop-flag></span>
            <div><h3 id="knou-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knou-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knou-regionpop-items" data-cpop-list></ul>
    </dialog>
</section>
