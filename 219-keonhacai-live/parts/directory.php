<?php
defined('ABSPATH') || exit;
$knl_link = ($args['link'] ?? 'league') === 'standings' ? 'knl_standings_url' : 'knl_league_url';
$knl_groups = knl_by_country($args['leagues'] ?? array());
if (!$knl_groups) {
    return;
}
?>
<section class="knl-unit knl-globe" data-directory>
    <header class="knl-unit-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="knl-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo knl_icon('search'); ?>
            <input type="search" id="knl-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="knl-unit-content knl-globe-groups">
        <?php foreach ($knl_groups as $g) : ?>
            <details class="knl-nationrow" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo knl_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($knl_link($l)); ?>"><?php echo knl_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="knl-globe-nothing" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="knl-regionpop" data-cpop aria-labelledby="knl-ctrypop-title">
        <header class="knl-regionpop-heading">
            <span class="knl-regionpop-standard" data-cpop-flag></span>
            <div><h3 id="knl-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="knl-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="knl-regionpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
