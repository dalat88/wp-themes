<?php
defined('ABSPATH') || exit;
$kbh_link = ($args['link'] ?? 'league') === 'standings' ? 'kbh_standings_url' : 'kbh_league_url';
$kbh_groups = kbh_by_country($args['leagues'] ?? array());
if (!$kbh_groups) {
    return;
}
?>
<section class="kbh-module kbh-globe" data-directory>
    <header class="kbh-module-caption">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kbh-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kbh_icon('search'); ?>
            <input type="search" id="kbh-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kbh-module-middle kbh-globe-groups">
        <?php foreach ($kbh_groups as $g) : ?>
            <details class="kbh-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kbh_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kbh_link($l)); ?>"><?php echo kbh_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kbh-globe-nil" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kbh-areapop" data-cpop aria-labelledby="kbh-ctrypop-title">
        <header class="kbh-areapop-caption">
            <span class="kbh-areapop-nationflag" data-cpop-flag></span>
            <div><h3 id="kbh-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kbh-areapop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kbh-areapop-roster" data-cpop-list></ul>
    </dialog>
</section>
