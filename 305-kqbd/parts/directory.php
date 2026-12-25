<?php
defined('ABSPATH') || exit;
$kqb_link = ($args['link'] ?? 'league') === 'standings' ? 'kqb_standings_url' : 'kqb_league_url';
$kqb_groups = kqb_by_country($args['leagues'] ?? array());
if (!$kqb_groups) {
    return;
}
?>
<section class="kqb-shelf kqb-lands" data-directory>
    <header class="kqb-shelf-masthead">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="kqb-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo kqb_icon('search'); ?>
            <input type="search" id="kqb-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="kqb-shelf-content kqb-lands-groups">
        <?php foreach ($kqb_groups as $g) : ?>
            <details class="kqb-countrypart" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo kqb_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($kqb_link($l)); ?>"><?php echo kqb_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="kqb-lands-vacant" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="kqb-regionpop" data-cpop aria-labelledby="kqb-ctrypop-title">
        <header class="kqb-regionpop-masthead">
            <span class="kqb-regionpop-flagpic" data-cpop-flag></span>
            <div><h3 id="kqb-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="kqb-regionpop-cancel" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="kqb-regionpop-catalog" data-cpop-list></ul>
    </dialog>
</section>
