<?php
defined('ABSPATH') || exit;
?>
<aside class="s111-beside" aria-label="Cột phụ">
    <?php
    echo s111_section('Đọc tiếp', s111_post_grid(s111_posts(5, '', 1), 's111-articles-slim'));
    dynamic_sidebar('s111-beside');
    ?>
</aside>
