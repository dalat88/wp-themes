<?php
defined('ABSPATH') || exit;
$kf_link = ($args['link'] ?? 'league') === 'standings' ? 'kf_standings_url' : 'kf_league_url';
$kf_groups = kf_by_country($args['leagues'] ?? array());
if (!$kf_groups) {
    return;
}
?>
<section class="kf-container kf-countries" data-directory>
    <header class="kf-container-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kf-sievebox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kf_icon('search'); ?>
            <input type="search" id="kf-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kf-container-bulk kf-countries-groups">
        <?php foreach ($kf_groups as $g) : ?>
            <details class="kf-state" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kf_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kf_link($l)); ?>"><?php echo kf_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kf-countries-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kf-nationbox" data-cpop aria-labelledby="kf-ctrypop-title">
        <header class="kf-nationbox-masthead">
            <span class="kf-nationbox-nationflag" data-cpop-flag></span>
            <div><h3 id="kf-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kf-nationbox-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kf-nationbox-roster" data-cpop-list></ul>
    </dialog>
</section>
