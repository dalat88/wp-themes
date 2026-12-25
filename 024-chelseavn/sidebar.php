<?php
defined('ABSPATH') || exit;
?>
<aside class="s275-flank" aria-label="Cột phụ">
    <?php
    echo s275_section('Đọc tiếp', s275_post_grid(s275_posts(5, '', 1), 's275-articles-slim'));
    dynamic_sidebar('s275-flank');
    ?>
</aside>
