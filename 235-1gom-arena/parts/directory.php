<?php
defined('ABSPATH') || exit;
$goar_link = ($args['link'] ?? 'league') === 'standings' ? 'goar_standings_url' : 'goar_league_url';
$goar_groups = goar_by_country($args['leagues'] ?? array());
if (!$goar_groups) {
    return;
}
?>
<section class="goar-shelf goar-globe" data-directory>
    <header class="goar-shelf-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="goar-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo goar_icon('search'); ?>
            <input type="search" id="goar-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="goar-shelf-core goar-globe-groups">
        <?php foreach ($goar_groups as $g) : ?>
            <details class="goar-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo goar_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($goar_link($l)); ?>"><?php echo goar_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="goar-globe-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="goar-areapop" data-cpop aria-labelledby="goar-ctrypop-title">
        <header class="goar-areapop-capline">
            <span class="goar-areapop-ensign" data-cpop-flag></span>
            <div><h3 id="goar-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="goar-areapop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="goar-areapop-catalog" data-cpop-list></ul>
    </dialog>
</section>
