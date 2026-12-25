<?php
defined('ABSPATH') || exit;
$kzlu_link = ($args['link'] ?? 'league') === 'standings' ? 'kzlu_standings_url' : 'kzlu_league_url';
$kzlu_groups = kzlu_by_country($args['leagues'] ?? array());
if (!$kzlu_groups) {
    return;
}
?>
<section class="kzlu-sheet kzlu-nations" data-directory>
    <header class="kzlu-sheet-crown">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kzlu-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kzlu_icon('search'); ?>
            <input type="search" id="kzlu-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kzlu-sheet-bulk kzlu-nations-groups">
        <?php foreach ($kzlu_groups as $g) : ?>
            <details class="kzlu-landname" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kzlu_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kzlu_link($l)); ?>"><?php echo kzlu_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kzlu-nations-blankbox" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kzlu-landpop" data-cpop aria-labelledby="kzlu-ctrypop-title">
        <header class="kzlu-landpop-crown">
            <span class="kzlu-landpop-flagpic" data-cpop-flag></span>
            <div><h3 id="kzlu-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kzlu-landpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kzlu-landpop-stack" data-cpop-list></ul>
    </dialog>
</section>
