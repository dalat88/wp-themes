<?php
defined('ABSPATH') || exit;
$kzhn_link = ($args['link'] ?? 'league') === 'standings' ? 'kzhn_standings_url' : 'kzhn_league_url';
$kzhn_groups = kzhn_by_country($args['leagues'] ?? array());
if (!$kzhn_groups) {
    return;
}
?>
<section class="kzhn-bay kzhn-globe" data-directory>
    <header class="kzhn-bay-toprow">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzhn-refinebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzhn_icon('search'); ?>
            <input type="search" id="kzhn-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzhn-bay-content kzhn-globe-groups">
        <?php foreach ($kzhn_groups as $g) : ?>
            <details class="kzhn-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzhn_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzhn_link($l)); ?>"><?php echo kzhn_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzhn-globe-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzhn-regionpop" data-cpop aria-labelledby="kzhn-ctrypop-title">
        <header class="kzhn-regionpop-toprow">
            <span class="kzhn-regionpop-flagpic" data-cpop-flag></span>
            <div><h3 id="kzhn-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzhn-regionpop-exit" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzhn-regionpop-stack" data-cpop-list></ul>
    </dialog>
</section>
