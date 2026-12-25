<?php
defined('ABSPATH') || exit;
$bdhn_link = ($args['link'] ?? 'league') === 'standings' ? 'bdhn_standings_url' : 'bdhn_league_url';
$bdhn_groups = bdhn_by_country($args['leagues'] ?? array());
if (!$bdhn_groups) {
    return;
}
?>
<section class="bdhn-sheet bdhn-worldmap" data-directory>
    <header class="bdhn-sheet-header">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdhn-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdhn_icon('search'); ?>
            <input type="search" id="bdhn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdhn-sheet-core bdhn-worldmap-groups">
        <?php foreach ($bdhn_groups as $g) : ?>
            <details class="bdhn-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdhn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdhn_link($l)); ?>"><?php echo bdhn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdhn-worldmap-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdhn-areapop" data-cpop aria-labelledby="bdhn-ctrypop-title">
        <header class="bdhn-areapop-header">
            <span class="bdhn-areapop-flagpic" data-cpop-flag></span>
            <div><h3 id="bdhn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdhn-areapop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdhn-areapop-series" data-cpop-list></ul>
    </dialog>
</section>
