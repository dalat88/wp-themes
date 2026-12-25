<?php
defined('ABSPATH') || exit;
$gom_link = ($args['link'] ?? 'league') === 'standings' ? 'gom_standings_url' : 'gom_league_url';
$gom_groups = gom_by_country($args['leagues'] ?? array());
if (!$gom_groups) {
    return;
}
?>
<section class="gom-module gom-worldmap" data-directory>
    <header class="gom-module-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gom-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gom_icon('search'); ?>
            <input type="search" id="gom-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gom-module-middle gom-worldmap-groups">
        <?php foreach ($gom_groups as $g) : ?>
            <details class="gom-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gom_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gom_link($l)); ?>"><?php echo gom_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gom-worldmap-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gom-areapop" data-cpop aria-labelledby="gom-ctrypop-title">
        <header class="gom-areapop-caption">
            <span class="gom-areapop-nationflag" data-cpop-flag></span>
            <div><h3 id="gom-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gom-areapop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gom-areapop-catalog" data-cpop-list></ul>
    </dialog>
</section>
