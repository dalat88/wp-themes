<?php
defined('ABSPATH') || exit;
$tnu_link = ($args['link'] ?? 'league') === 'standings' ? 'tnu_standings_url' : 'tnu_league_url';
$tnu_groups = tnu_by_country($args['leagues'] ?? array());
if (!$tnu_groups) {
    return;
}
?>
<section class="tnu-shelf tnu-worldlist" data-directory>
    <header class="tnu-shelf-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tnu-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tnu_icon('search'); ?>
            <input type="search" id="tnu-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tnu-shelf-core tnu-worldlist-groups">
        <?php foreach ($tnu_groups as $g) : ?>
            <details class="tnu-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tnu_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tnu_link($l)); ?>"><?php echo tnu_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tnu-worldlist-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tnu-nationbox" data-cpop aria-labelledby="tnu-ctrypop-title">
        <header class="tnu-nationbox-toprow">
            <span class="tnu-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="tnu-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tnu-nationbox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tnu-nationbox-series" data-cpop-list></ul>
    </dialog>
</section>
