<?php
defined('ABSPATH') || exit;
$gocu_link = ($args['link'] ?? 'league') === 'standings' ? 'gocu_standings_url' : 'gocu_league_url';
$gocu_groups = gocu_by_country($args['leagues'] ?? array());
if (!$gocu_groups) {
    return;
}
?>
<section class="gocu-block gocu-countries" data-directory>
    <header class="gocu-block-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gocu-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gocu_icon('search'); ?>
            <input type="search" id="gocu-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gocu-block-content gocu-countries-groups">
        <?php foreach ($gocu_groups as $g) : ?>
            <details class="gocu-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gocu_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gocu_link($l)); ?>"><?php echo gocu_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gocu-countries-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gocu-nationpop" data-cpop aria-labelledby="gocu-ctrypop-title">
        <header class="gocu-nationpop-heading">
            <span class="gocu-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="gocu-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gocu-nationpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gocu-nationpop-series" data-cpop-list></ul>
    </dialog>
</section>
