<?php
defined('ABSPATH') || exit;
$gml_link = ($args['link'] ?? 'league') === 'standings' ? 'gml_standings_url' : 'gml_league_url';
$gml_groups = gml_by_country($args['leagues'] ?? array());
if (!$gml_groups) {
    return;
}
?>
<section class="gml-pane gml-nations" data-directory>
    <header class="gml-pane-heading">
        <h2><?php echo esc_html($args['title'] ?? 'Tất cả giải đấu'); ?></h2>
        <label class="gml-filterpane">
            <span class="screen-reader-text">Tìm giải hoặc quốc gia</span>
            <?php echo gml_icon('search'); ?>
            <input type="search" id="gml-dir-q" name="q" placeholder="Tìm giải, quốc gia…" data-directory-search autocomplete="off">
        </label>
    </header>
    <div class="gml-pane-middle gml-nations-groups">
        <?php foreach ($gml_groups as $g) : ?>
            <details class="gml-peoples" data-directory-group>
                <summary aria-haspopup="dialog"><?php echo gml_img('flags', $g['flag'], 'Cờ ' . $g['country'], 18); ?><span><?php echo esc_html($g['country']); ?></span><small><?php echo count($g['leagues']); ?> giải</small></summary>
                <ul>
                    <?php foreach ($g['leagues'] as $l) : ?>
                        <li data-search="<?php echo esc_attr(strtolower(remove_accents($l['name'] . ($l['name_en'] !== $l['name'] ? ' ' . $l['name_en'] : '')))); ?>"><a href="<?php echo esc_url($gml_link($l)); ?>"><?php echo gml_img('leagues', $l['logo'], 'Logo ' . $l['name'], 20); ?><span><?php echo esc_html($l['name']); ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
        <p class="gml-nations-zero" hidden>Không tìm thấy giải phù hợp.</p>
    </div>
    <dialog class="gml-regionpop" data-cpop aria-labelledby="gml-ctrypop-title">
        <header class="gml-regionpop-heading">
            <span class="gml-regionpop-nationflag" data-cpop-flag></span>
            <div><h3 id="gml-ctrypop-title" data-cpop-title></h3><small data-cpop-count></small></div>
            <button type="button" class="gml-regionpop-dismiss" data-cpop-close aria-label="Đóng"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
        </header>
        <ul class="gml-regionpop-series" data-cpop-list></ul>
    </dialog>
</section>
