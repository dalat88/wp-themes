<?php
defined('ABSPATH') || exit;
$tlp_link = ($args['link'] ?? 'league') === 'standings' ? 'tlp_standings_url' : 'tlp_league_url';
$tlp_groups = tlp_by_country($args['leagues'] ?? array());
if (!$tlp_groups) {
    return;
}
?>
<section class="tlp-pane tlp-worldlist" data-directory>
    <header class="tlp-pane-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tlp-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tlp_icon('search'); ?>
            <input type="search" id="tlp-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tlp-pane-inner tlp-worldlist-groups">
        <?php foreach ($tlp_groups as $g) : ?>
            <details class="tlp-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tlp_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tlp_link($l)); ?>"><?php echo tlp_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tlp-worldlist-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tlp-nationpop" data-cpop aria-labelledby="tlp-ctrypop-title">
        <header class="tlp-nationpop-toprow">
            <span class="tlp-nationpop-ensign" data-cpop-flag></span>
            <div><h3 id="tlp-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tlp-nationpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tlp-nationpop-series" data-cpop-list></ul>
    </dialog>
</section>
