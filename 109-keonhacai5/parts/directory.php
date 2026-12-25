<?php
defined('ABSPATH') || exit;
$knm_link = ($args['link'] ?? 'league') === 'standings' ? 'knm_standings_url' : 'knm_league_url';
$knm_groups = knm_by_country($args['leagues'] ?? array());
if (!$knm_groups) {
    return;
}
?>
<section class="knm-section knm-globe" data-directory>
    <header class="knm-section-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knm-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knm_icon('search'); ?>
            <input type="search" id="knm-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knm-section-bulk knm-globe-groups">
        <?php foreach ($knm_groups as $g) : ?>
            <details class="knm-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knm_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knm_link($l)); ?>"><?php echo knm_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knm-globe-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knm-nationpop" data-cpop aria-labelledby="knm-ctrypop-title">
        <header class="knm-nationpop-crown">
            <span class="knm-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="knm-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knm-nationpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knm-nationpop-roster" data-cpop-list></ul>
    </dialog>
</section>
