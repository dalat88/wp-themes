<?php
defined('ABSPATH') || exit;
?>
<aside class="s186-sidepart" aria-label="Cột phụ">
    <?php
    echo s186_section('Đọc tiếp', s186_post_grid(s186_posts(5, '', 1), 's186-articles-slim'));
    dynamic_sidebar('s186-sidepart');
    ?>
</aside>
