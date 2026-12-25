<?php
defined('ABSPATH') || exit;
$kzng_link = ($args['link'] ?? 'league') === 'standings' ? 'kzng_standings_url' : 'kzng_league_url';
$kzng_groups = kzng_by_country($args['leagues'] ?? array());
if (!$kzng_groups) {
    return;
}
?>
<section class="kzng-sheet kzng-nations" data-directory>
    <header class="kzng-sheet-topline">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzng-siftbox">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzng_icon('search'); ?>
            <input type="search" id="kzng-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzng-sheet-bulk kzng-nations-groups">
        <?php foreach ($kzng_groups as $g) : ?>
            <details class="kzng-homeland" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzng_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzng_link($l)); ?>"><?php echo kzng_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzng-nations-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzng-areapop" data-cpop aria-labelledby="kzng-ctrypop-title">
        <header class="kzng-areapop-topline">
            <span class="kzng-areapop-nationflag" data-cpop-flag></span>
            <div><h3 id="kzng-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzng-areapop-shut" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzng-areapop-stack" data-cpop-list></ul>
    </dialog>
</section>
