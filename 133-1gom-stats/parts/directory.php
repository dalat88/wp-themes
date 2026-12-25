<?php
defined('ABSPATH') || exit;
$gost_link = ($args['link'] ?? 'league') === 'standings' ? 'gost_standings_url' : 'gost_league_url';
$gost_groups = gost_by_country($args['leagues'] ?? array());
if (!$gost_groups) {
    return;
}
?>
<section class="gost-unit gost-globe" data-directory>
    <header class="gost-unit-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gost-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gost_icon('search'); ?>
            <input type="search" id="gost-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gost-unit-core gost-globe-groups">
        <?php foreach ($gost_groups as $g) : ?>
            <details class="gost-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gost_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gost_link($l)); ?>"><?php echo gost_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gost-globe-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gost-nationbox" data-cpop aria-labelledby="gost-ctrypop-title">
        <header class="gost-nationbox-capline">
            <span class="gost-nationbox-standard" data-cpop-flag></span>
            <div><h3 id="gost-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gost-nationbox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gost-nationbox-lineup" data-cpop-list></ul>
    </dialog>
</section>
