<?php
defined('ABSPATH') || exit;
$utng_link = ($args['link'] ?? 'league') === 'standings' ? 'utng_standings_url' : 'utng_league_url';
$utng_groups = utng_by_country($args['leagues'] ?? array());
if (!$utng_groups) {
    return;
}
?>
<section class="utng-tray utng-globe" data-directory>
    <header class="utng-tray-topline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="utng-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo utng_icon('search'); ?>
            <input type="search" id="utng-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="utng-tray-core utng-globe-groups">
        <?php foreach ($utng_groups as $g) : ?>
            <details class="utng-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo utng_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($utng_link($l)); ?>"><?php echo utng_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="utng-globe-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="utng-areapop" data-cpop aria-labelledby="utng-ctrypop-title">
        <header class="utng-areapop-topline">
            <span class="utng-areapop-standard" data-cpop-flag></span>
            <div><h3 id="utng-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="utng-areapop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="utng-areapop-catalog" data-cpop-list></ul>
    </dialog>
</section>
