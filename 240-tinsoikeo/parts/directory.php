<?php
defined('ABSPATH') || exit;
$tsk_link = ($args['link'] ?? 'league') === 'standings' ? 'tsk_standings_url' : 'tsk_league_url';
$tsk_groups = tsk_by_country($args['leagues'] ?? array());
if (!$tsk_groups) {
    return;
}
?>
<section class="tsk-bay tsk-countries" data-directory>
    <header class="tsk-bay-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="tsk-narrowbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo tsk_icon('search'); ?>
            <input type="search" id="tsk-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="tsk-bay-content tsk-countries-groups">
        <?php foreach ($tsk_groups as $g) : ?>
            <details class="tsk-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo tsk_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($tsk_link($l)); ?>"><?php echo tsk_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="tsk-countries-void" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="tsk-regionpop" data-cpop aria-labelledby="tsk-ctrypop-title">
        <header class="tsk-regionpop-crown">
            <span class="tsk-regionpop-standard" data-cpop-flag></span>
            <div><h3 id="tsk-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="tsk-regionpop-closing" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="tsk-regionpop-lineup" data-cpop-list></ul>
    </dialog>
</section>
