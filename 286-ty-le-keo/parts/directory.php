<?php
defined('ABSPATH') || exit;
$tyl_link = ($args['link'] ?? 'league') === 'standings' ? 'tyl_standings_url' : 'tyl_league_url';
$tyl_groups = tyl_by_country($args['leagues'] ?? array());
if (!$tyl_groups) {
    return;
}
?>
<section class="tyl-frame tyl-lands" data-directory>
    <header class="tyl-frame-capline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tyl-filterset">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tyl_icon('search'); ?>
            <input type="search" id="tyl-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tyl-frame-middle tyl-lands-groups">
        <?php foreach ($tyl_groups as $g) : ?>
            <details class="tyl-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tyl_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tyl_link($l)); ?>"><?php echo tyl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tyl-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tyl-nationbox" data-cpop aria-labelledby="tyl-ctrypop-title">
        <header class="tyl-nationbox-capline">
            <span class="tyl-nationbox-flagpic" data-cpop-flag></span>
            <div><h3 id="tyl-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tyl-nationbox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tyl-nationbox-lineup" data-cpop-list></ul>
    </dialog>
</section>
