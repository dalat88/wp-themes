<?php
defined('ABSPATH') || exit;
$kbl_link = ($args['link'] ?? 'league') === 'standings' ? 'kbl_standings_url' : 'kbl_league_url';
$kbl_groups = kbl_by_country($args['leagues'] ?? array());
if (!$kbl_groups) {
    return;
}
?>
<section class="kbl-tray kbl-worldlist" data-directory>
    <header class="kbl-tray-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kbl-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kbl_icon('search'); ?>
            <input type="search" id="kbl-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kbl-tray-core kbl-worldlist-groups">
        <?php foreach ($kbl_groups as $g) : ?>
            <details class="kbl-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kbl_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kbl_link($l)); ?>"><?php echo kbl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kbl-worldlist-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kbl-regionpop" data-cpop aria-labelledby="kbl-ctrypop-title">
        <header class="kbl-regionpop-heading">
            <span class="kbl-regionpop-ensign" data-cpop-flag></span>
            <div><h3 id="kbl-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kbl-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kbl-regionpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
