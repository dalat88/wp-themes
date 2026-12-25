<?php
defined('ABSPATH') || exit;
$knlv_link = ($args['link'] ?? 'league') === 'standings' ? 'knlv_standings_url' : 'knlv_league_url';
$knlv_groups = knlv_by_country($args['leagues'] ?? array());
if (!$knlv_groups) {
    return;
}
?>
<section class="knlv-shelf knlv-worldmap" data-directory>
    <header class="knlv-shelf-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knlv-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knlv_icon('search'); ?>
            <input type="search" id="knlv-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knlv-shelf-core knlv-worldmap-groups">
        <?php foreach ($knlv_groups as $g) : ?>
            <details class="knlv-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knlv_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knlv_link($l)); ?>"><?php echo knlv_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knlv-worldmap-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knlv-areapop" data-cpop aria-labelledby="knlv-ctrypop-title">
        <header class="knlv-areapop-caption">
            <span class="knlv-areapop-standard" data-cpop-flag></span>
            <div><h3 id="knlv-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knlv-areapop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knlv-areapop-roster" data-cpop-list></ul>
    </dialog>
</section>
