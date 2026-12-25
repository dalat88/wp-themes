<?php
defined('ABSPATH') || exit;
$bdtv_link = ($args['link'] ?? 'league') === 'standings' ? 'bdtv_standings_url' : 'bdtv_league_url';
$bdtv_groups = bdtv_by_country($args['leagues'] ?? array());
if (!$bdtv_groups) {
    return;
}
?>
<section class="bdtv-frame bdtv-lands" data-directory>
    <header class="bdtv-frame-upperbar">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="bdtv-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo bdtv_icon('search'); ?>
            <input type="search" id="bdtv-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="bdtv-frame-middle bdtv-lands-groups">
        <?php foreach ($bdtv_groups as $g) : ?>
            <details class="bdtv-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo bdtv_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($bdtv_link($l)); ?>"><?php echo bdtv_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="bdtv-lands-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="bdtv-nationbox" data-cpop aria-labelledby="bdtv-ctrypop-title">
        <header class="bdtv-nationbox-upperbar">
            <span class="bdtv-nationbox-standard" data-cpop-flag></span>
            <div><h3 id="bdtv-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="bdtv-nationbox-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="bdtv-nationbox-roster" data-cpop-list></ul>
    </dialog>
</section>
