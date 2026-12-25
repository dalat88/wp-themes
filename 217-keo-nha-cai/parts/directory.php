<?php
defined('ABSPATH') || exit;
$knk_link = ($args['link'] ?? 'league') === 'standings' ? 'knk_standings_url' : 'knk_league_url';
$knk_groups = knk_by_country($args['leagues'] ?? array());
if (!$knk_groups) {
    return;
}
?>
<section class="knk-sheet knk-globe" data-directory>
    <header class="knk-sheet-lintel">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knk-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knk_icon('search'); ?>
            <input type="search" id="knk-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knk-sheet-middle knk-globe-groups">
        <?php foreach ($knk_groups as $g) : ?>
            <details class="knk-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knk_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knk_link($l)); ?>"><?php echo knk_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knk-globe-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knk-nationpop" data-cpop aria-labelledby="knk-ctrypop-title">
        <header class="knk-nationpop-lintel">
            <span class="knk-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="knk-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knk-nationpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knk-nationpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
