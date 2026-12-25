<?php
defined('ABSPATH') || exit;
$skn_link = ($args['link'] ?? 'league') === 'standings' ? 'skn_standings_url' : 'skn_league_url';
$skn_groups = skn_by_country($args['leagues'] ?? array());
if (!$skn_groups) {
    return;
}
?>
<section class="skn-module skn-countries" data-directory>
    <header class="skn-module-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="skn-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo skn_icon('search'); ?>
            <input type="search" id="skn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="skn-module-inner skn-countries-groups">
        <?php foreach ($skn_groups as $g) : ?>
            <details class="skn-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo skn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($skn_link($l)); ?>"><?php echo skn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="skn-countries-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="skn-areapop" data-cpop aria-labelledby="skn-ctrypop-title">
        <header class="skn-areapop-toprow">
            <span class="skn-areapop-nationflag" data-cpop-flag></span>
            <div><h3 id="skn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="skn-areapop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="skn-areapop-items" data-cpop-list></ul>
    </dialog>
</section>
