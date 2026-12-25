<?php
defined('ABSPATH') || exit;
$bdbh_link = ($args['link'] ?? 'league') === 'standings' ? 'bdbh_standings_url' : 'bdbh_league_url';
$bdbh_groups = bdbh_by_country($args['leagues'] ?? array());
if (!$bdbh_groups) {
    return;
}
?>
<section class="bdbh-section bdbh-globe" data-directory>
    <header class="bdbh-section-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdbh-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdbh_icon('search'); ?>
            <input type="search" id="bdbh-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdbh-section-core bdbh-globe-groups">
        <?php foreach ($bdbh_groups as $g) : ?>
            <details class="bdbh-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdbh_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdbh_link($l)); ?>"><?php echo bdbh_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdbh-globe-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdbh-nationbox" data-cpop aria-labelledby="bdbh-ctrypop-title">
        <header class="bdbh-nationbox-crown">
            <span class="bdbh-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="bdbh-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdbh-nationbox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdbh-nationbox-lineup" data-cpop-list></ul>
    </dialog>
</section>
