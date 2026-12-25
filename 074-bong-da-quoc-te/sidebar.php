<?php
defined('ABSPATH') || exit;

$here = get_the_ID();
$more = array_slice(array_filter(s145_posts(6), fn ($p) => $p['id'] !== $here), 0, 5);
?>
<aside class="s145-drift" aria-label="Đọc thêm">
    <?php
    echo s145_section('Đọc thêm', s145_post_grid($more));
    dynamic_sidebar('s145-sidepart');
    ?>
</aside>
