<?php
defined('ABSPATH') || exit;
$knah_link = ($args['link'] ?? 'league') === 'standings' ? 'knah_standings_url' : 'knah_league_url';
$knah_groups = knah_by_country($args['leagues'] ?? array());
if (!$knah_groups) {
    return;
}
?>
<section class="knah-shelf knah-lands" data-directory>
    <header class="knah-shelf-frontline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knah-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knah_icon('search'); ?>
            <input type="search" id="knah-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knah-shelf-inner knah-lands-groups">
        <?php foreach ($knah_groups as $g) : ?>
            <details class="knah-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knah_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knah_link($l)); ?>"><?php echo knah_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knah-lands-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knah-countrybox" data-cpop aria-labelledby="knah-ctrypop-title">
        <header class="knah-countrybox-frontline">
            <span class="knah-countrybox-flagpic" data-cpop-flag></span>
            <div><h3 id="knah-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knah-countrybox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knah-countrybox-stack" data-cpop-list></ul>
    </dialog>
</section>
