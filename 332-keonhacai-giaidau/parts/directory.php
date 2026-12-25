<?php
defined('ABSPATH') || exit;
$kngd_link = ($args['link'] ?? 'league') === 'standings' ? 'kngd_standings_url' : 'kngd_league_url';
$kngd_groups = kngd_by_country($args['leagues'] ?? array());
if (!$kngd_groups) {
    return;
}
?>
<section class="kngd-unit kngd-worldlist" data-directory>
    <header class="kngd-unit-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kngd-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kngd_icon('search'); ?>
            <input type="search" id="kngd-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kngd-unit-inner kngd-worldlist-groups">
        <?php foreach ($kngd_groups as $g) : ?>
            <details class="kngd-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kngd_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kngd_link($l)); ?>"><?php echo kngd_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kngd-worldlist-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kngd-nationpop" data-cpop aria-labelledby="kngd-ctrypop-title">
        <header class="kngd-nationpop-lintel">
            <span class="kngd-nationpop-flagpic" data-cpop-flag></span>
            <div><h3 id="kngd-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kngd-nationpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kngd-nationpop-series" data-cpop-list></ul>
    </dialog>
</section>
