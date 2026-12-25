<?php
defined('ABSPATH') || exit;
$knpr_link = ($args['link'] ?? 'league') === 'standings' ? 'knpr_standings_url' : 'knpr_league_url';
$knpr_groups = knpr_by_country($args['leagues'] ?? array());
if (!$knpr_groups) {
    return;
}
?>
<section class="knpr-slab knpr-worldlist" data-directory>
    <header class="knpr-slab-titlebar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knpr-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knpr_icon('search'); ?>
            <input type="search" id="knpr-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knpr-slab-core knpr-worldlist-groups">
        <?php foreach ($knpr_groups as $g) : ?>
            <details class="knpr-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knpr_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knpr_link($l)); ?>"><?php echo knpr_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knpr-worldlist-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knpr-nationpop" data-cpop aria-labelledby="knpr-ctrypop-title">
        <header class="knpr-nationpop-titlebar">
            <span class="knpr-nationpop-nationflag" data-cpop-flag></span>
            <div><h3 id="knpr-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knpr-nationpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knpr-nationpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
