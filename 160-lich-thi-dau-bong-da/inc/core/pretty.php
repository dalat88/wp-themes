<?php
defined('ABSPATH') || exit;

const S111_PRETTY_INDENT = '  ';

const S111_PRETTY_WIDTH = 160;

const S111_PRETTY_LIST_ATTRS = array('class' => 1, 'srcset' => 1, 'sizes' => 1, 'd' => 1, 'points' => 1);

const S111_PRETTY_WS = '[ \t\n\r\f]';

const S111_PRETTY_BLOCK = array(
    'html' => 1, 'head' => 1, 'body' => 1, 'header' => 1, 'footer' => 1, 'main' => 1, 'nav' => 1, 'section' => 1,
    'article' => 1, 'aside' => 1, 'div' => 1, 'p' => 1, 'h1' => 1, 'h2' => 1, 'h3' => 1, 'h4' => 1, 'h5' => 1, 'h6' => 1,
    'ul' => 1, 'ol' => 1, 'li' => 1, 'dl' => 1, 'dt' => 1, 'dd' => 1, 'table' => 1, 'thead' => 1, 'tbody' => 1,
    'tfoot' => 1, 'tr' => 1, 'td' => 1, 'th' => 1, 'caption' => 1, 'colgroup' => 1, 'col' => 1, 'form' => 1,
    'fieldset' => 1, 'legend' => 1, 'figure' => 1, 'figcaption' => 1, 'blockquote' => 1, 'hr' => 1, 'address' => 1,
    'details' => 1, 'summary' => 1, 'dialog' => 1, 'menu' => 1, 'hgroup' => 1, 'search' => 1, 'optgroup' => 1,
    'option' => 1,
);

const S111_PRETTY_SVG = array(
    'svg' => 1, 'g' => 1, 'defs' => 1, 'symbol' => 1, 'clippath' => 1, 'mask' => 1, 'lineargradient' => 1,
    'radialgradient' => 1, 'pattern' => 1, 'marker' => 1, 'filter' => 1,
);

const S111_PRETTY_HIDDEN = array('head' => 1, 'meta' => 1, 'link' => 1, 'title' => 1, 'base' => 1, 'script' => 1, 'style' => 1, 'noscript' => 1, 'template' => 1);

const S111_PRETTY_VOID = array(
    'area' => 1, 'base' => 1, 'br' => 1, 'col' => 1, 'embed' => 1, 'hr' => 1, 'img' => 1, 'input' => 1, 'link' => 1,
    'meta' => 1, 'source' => 1, 'track' => 1, 'wbr' => 1, 'param' => 1, 'keygen' => 1,
);

const S111_PRETTY_RAWTEXT = array('script' => 1, 'style' => 1, 'textarea' => 1, 'title' => 1, 'pre' => 1, 'xmp' => 1, 'noscript' => 1);

const S111_PRETTY_DISPLAY_BLOCK = array(
    'block' => 1, 'flex' => 1, 'grid' => 1, 'table' => 1, 'list-item' => 1, 'flow-root' => 1, 'none' => 1,
    'table-row' => 1, 'table-cell' => 1, 'table-row-group' => 1, 'table-header-group' => 1, 'table-footer-group' => 1,
    'table-caption' => 1, 'table-column' => 1, 'table-column-group' => 1,
);
const S111_PRETTY_DISPLAY_BOX = array('inline-block' => 1, 'inline-flex' => 1, 'inline-grid' => 1, 'inline-table' => 1);

const S111_PRETTY_BOX = array('button' => 1, 'select' => 1, 'video' => 1, 'audio' => 1);

const S111_PRETTY_DISPLAY_FLEX = array('flex' => 1, 'grid' => 1, 'inline-flex' => 1, 'inline-grid' => 1, 'none' => 1);

function s111_pretty_css_hints(string $css, array $hints = array()): array
{
    $hints += array('disp' => array(), 'tag_inline' => array(), 'tag_box' => array(), 'raw' => array(), 'raw_tag' => array());
    $css = preg_replace('~/\*.*?\*/~s', '', $css);
    if (!preg_match_all('/([^{}]+)\{([^{}]*)\}/', $css, $rules, PREG_SET_ORDER)) {
        return $hints;
    }
    $hints = s111_pretty_tag_boxes($css, $hints);
    $ws = S111_PRETTY_WS;
    foreach ($rules as [, $selectors, $body]) {
        $display = preg_match("/(?<![\\w-])display$ws*:$ws*([^;}!]+)/i", $body, $dm) ? strtolower(trim($dm[1])) : '';
        $raw = (bool) preg_match("/white-space$ws*:$ws*(pre|break-spaces)/i", $body);
        if ($display === '' && !$raw) {
            continue;
        }
        foreach (explode(',', $selectors) as $sel) {
            $sel = trim($sel);
            if ($sel === '' || $sel[0] === '@' || preg_match('/::?(before|after|marker|placeholder|selection|first-line|first-letter|backdrop|file-selector-button)\b/i', $sel)) {
                continue;
            }
            $parts = preg_split("/$ws*[ \\t\\n\\r\\f>+~]$ws*/", $sel);
            $last = preg_replace('/:{1,2}[\w-]+(\([^)]*\))?/', '', (string) end($parts));
            if (preg_match_all('/\.([\w-]+)/', $last, $m)) {
                foreach ($m[1] as $class) {
                    if ($display !== '') {
                        $hints['disp'][$class][$display] = 1;
                    }
                    if ($raw) {
                        $hints['raw'][$class] = 1;
                    }
                }
                continue;
            }
            if (!preg_match('/^([a-z][a-z0-9-]*)/i', $last, $t) || in_array(strtolower($t[1]), array('html', 'body'), true)) {
                continue;
            }
            $tag = strtolower($t[1]);
            if ($raw) {
                $hints['raw_tag'][$tag] = 1;
            }
            if ($display !== '' && !isset(S111_PRETTY_DISPLAY_BLOCK[$display])) {
                $ctx = array();
                for ($i = count($parts) - 2; $i >= 0; $i--) {
                    $part = preg_replace('/:{1,2}[\w-]+(\([^)]*\))?/', '', $parts[$i]);
                    if (preg_match_all('/\.([\w-]+)/', $part, $cm)) {
                        array_push($ctx, ...$cm[1]);
                    }
                }
                $ctx = array_unique($ctx);
                sort($ctx);
                $hints['tag_inline'][$tag][$ctx ? implode(' ', $ctx) : '*'] = 1;
            }
        }
    }
    return $hints;
}

function s111_pretty_tag_boxes(string $css, array $hints): array
{
    $base = preg_replace('/@(?:media|supports|container)[^{]*\{(?:[^{}]*\{[^{}]*\})*[^{}]*\}/', '', $css);
    if (!preg_match_all('/([^{};]+)\{([^{}]*(?<![\w-])display\s*:\s*([a-z-]+)[^{}]*)\}/', (string) $base, $rules, PREG_SET_ORDER)) {
        return $hints;
    }
    foreach ($rules as $rule) {
        foreach (explode(',', $rule[1]) as $selector) {
            $selector = trim($selector);
            if (!preg_match('/^(.*?)(\s*>\s*|\s+)([a-z][a-z0-9]*)$/s', $selector, $m) || preg_match('/[:+~#\[*@]/', $selector)) {
                continue;
            }
            preg_match_all('/(?<![\w.-])[a-z][a-z0-9]*|\.[\w-]+/', $m[1], $all);
            $parent = array();
            if (trim($m[2]) === '>') {
                $parts = preg_split('/[\s>]+/', trim($m[1]));
                preg_match_all('/(?<![\w.-])[a-z][a-z0-9]*|\.[\w-]+/', (string) end($parts), $own);
                $parent = $own[0];
            }
            $hints['tag_box'][$m[3]][$selector] = array($all[0], $parent, $rule[3]);
        }
    }
    return $hints;
}

function s111_pretty_tag_box(array $rules, array $anc, array $parent): string
{
    $found = array();
    foreach ($rules as [$needs, $direct, $display]) {
        foreach ($needs as $need) {
            if (!isset($anc[$need])) {
                continue 2;
            }
        }
        foreach ($direct as $need) {
            if (!isset($parent[$need])) {
                continue 2;
            }
        }
        $found[$display] = 1;
    }
    foreach (array_keys($found) as $display) {
        if ($display === 'none' || (!isset(S111_PRETTY_DISPLAY_BLOCK[$display]) && !isset(S111_PRETTY_DISPLAY_BOX[$display]))) {
            return '';
        }
    }
    return count($found) === 1 ? (string) array_key_first($found) : '';
}

function s111_pretty_js_hints(string $js, array $hints = array()): array
{
    if (!preg_match_all('/classList\s*\.\s*(?:add|toggle|replace)\s*\(([^()]*)\)|className\s*\+?=\s*([^;\n]*)/', $js, $m)) {
        return $hints;
    }
    $code = implode("\n", $m[1]) . "\n" . implode("\n", $m[2]);
    if (preg_match_all('/"([^"\n]*)"|\'([^\'\n]*)\'|`([^`]*)`/', $code, $s)) {
        $words = preg_split('/[^\w-]+/', implode(' ', $s[1]) . ' ' . implode(' ', $s[2]) . ' ' . implode(' ', $s[3]), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($words as $w) {
            $hints['js'][$w] = 1;
        }
    }
    return $hints;
}

function s111_pretty_sets(array $hints): array
{
    $sets = array('blockish' => array(), 'flex' => array(), 'inline' => array(), 'box' => array());
    foreach ($hints['disp'] ?? array() as $class => $values) {
        if (count($values) === 1 && isset($values['none'])) {
            continue;
        }
        $block = $flex = $box = true;
        foreach ($values as $v => $_) {
            $block = $block && isset(S111_PRETTY_DISPLAY_BLOCK[$v]);
            $flex = $flex && isset(S111_PRETTY_DISPLAY_FLEX[$v]);
            $box = $box && (isset(S111_PRETTY_DISPLAY_BLOCK[$v]) || isset(S111_PRETTY_DISPLAY_BOX[$v]));
        }
        if ($box) {
            $sets['box'][$class] = 1;
        }
        if ($block) {
            $sets['blockish'][$class] = 1;
        } else {
            $sets['inline'][$class] = 1;
        }
        if ($flex && count($values) > (isset($values['none']) ? 1 : 0)) {
            $sets['flex'][$class] = 1;
        }
    }
    return $sets;
}

final class S111_Pretty_Node
{
    public $t;
    public $tag;
    public $open;
    public $close;
    public $kids;
    public $start;
    public $end;
    public $inner;
    public $block;
    public $box;
    public $expand;
    public $flex;
    public $hard;
    public $hasraw;
    public $raw;
    public $svg;

    public function __construct(string $t, int $start, int $end)
    {
        $this->t = $t;
        $this->start = $start;
        $this->end = $end;
    }
}

function s111_pretty_parse(string $html): S111_Pretty_Node
{
    $root = new S111_Pretty_Node('root', 0, strlen($html));
    $root->tag = '';
    $root->kids = array();
    $stack = array($root);
    $opens = array();
    $len = strlen($html);
    $pos = 0;
    $re = '~<!--.*?-->|<!\[CDATA\[.*?\]\]>|<![^>]*>|<(/?)([a-zA-Z][a-zA-Z0-9:._-]*)((?:[^>"\']|"[^"]*"|\'[^\']*\')*)>~s';
    while ($pos < $len && preg_match($re, $html, $m, PREG_OFFSET_CAPTURE, $pos)) {
        $at = $m[0][1];
        $tok = $m[0][0];
        $top = end($stack);
        if ($at > $pos) {
            $top->kids[] = new S111_Pretty_Node('text', $pos, $at);
        }
        $pos = $at + strlen($tok);
        if (!isset($m[2]) || $m[2][1] < 0) {
            $top->kids[] = new S111_Pretty_Node('cm', $at, $pos);
            continue;
        }
        $tag = strtolower($m[2][0]);
        if ($m[1][0] === '/') {
            for ($i = count($stack) - 1; $i > 0; $i--) {
                if ($stack[$i]->tag === $tag) {
                    for ($j = count($stack) - 1; $j >= $i; $j--) {
                        $stack[$j]->end = $j === $i ? $pos : $at;
                        $stack[$j]->close = $j === $i ? ($opens[$tok] ??= $tok) : '';
                    }
                    $stack = array_slice($stack, 0, $i);
                    continue 2;
                }
            }
            $top->kids[] = new S111_Pretty_Node('text', $at, $pos);
            continue;
        }
        $attrs = $m[3][0];
        $el = new S111_Pretty_Node('el', $at, $pos);
        $el->tag = $tag;
        $el->open = $opens[$tok] ??= s111_pretty_open($tok);
        $el->close = '';
        $el->kids = array();
        $top->kids[] = $el;
        if (isset(S111_PRETTY_VOID[$tag]) || substr(rtrim($attrs), -1) === '/') {
            continue;
        }
        if (isset(S111_PRETTY_RAWTEXT[$tag])) {
            $close = stripos($html, '</' . $tag, $pos);
            if ($close === false) {
                $el->inner = substr($html, $pos);
                $el->end = $pos = $len;
                continue;
            }
            $gt = strpos($html, '>', $close);
            $gt = $gt === false ? $len - 1 : $gt;
            $el->inner = substr($html, $pos, $close - $pos);
            $el->close = substr($html, $close, $gt + 1 - $close);
            $el->end = $pos = $gt + 1;
            continue;
        }
        $stack[] = $el;
    }
    if ($pos < $len) {
        end($stack)->kids[] = new S111_Pretty_Node('text', $pos, $len);
    }
    for ($i = count($stack) - 1; $i > 0; $i--) {
        $stack[$i]->end = $len;
    }
    return $root;
}

function s111_pretty_open(string $tag): string
{
    if (!preg_match('~^<([a-zA-Z][a-zA-Z0-9:._-]*)(.*?)(/?)>$~s', $tag, $m)) {
        return $tag;
    }
    $name = strtolower($m[1]);
    $void = isset(S111_PRETTY_VOID[$name]);
    $out = '<' . $m[1];
    preg_match_all('~([^\s=/"\'][^\s=]*)(?:\s*=\s*("[^"]*"|\'[^\']*\'|[^\s"\']+))?~s', $m[2], $attrs, PREG_SET_ORDER);
    foreach ($attrs as $a) {
        if (!isset($a[2])) {
            $out .= ' ' . $a[1];
            continue;
        }
        $quoted = $a[2][0] === '"' || $a[2][0] === "'";
        $value = $quoted ? substr($a[2], 1, -1) : $a[2];
        $key = strtolower($a[1]);
        if (isset(S111_PRETTY_LIST_ATTRS[$key])) {
            $value = trim(preg_replace('/[ \t\r\n\f]+/', ' ', $value));
        }
        // SVG permits whitespace before a command. Keep numeric tokens intact.
        if ($name === 'path' && $key === 'd' && strlen($value) > 640) {
            $value = preg_replace('/(.{320,640}?)(?=[MmLlHhVvCcSsQqTtAaZz])/', "$1\n  ", $value);
        }
        if (($key === 'class' && $value === '') || ($name === 'link' && $key === 'media' && $value === 'all')) {
            continue;
        }
        if ($quoted && $a[2][0] === '"' && preg_match('/^(?:\{|\[\{)&quot;/', $value) && !str_contains($value, "'")) {
            $out .= ' ' . $a[1] . "='" . str_replace('&quot;', '"', $value) . "'";
            continue;
        }
        $quote = $quoted && $a[2][0] === "'" && str_contains($value, '"') ? "'" : '"';
        $out .= ' ' . $a[1] . '=' . $quote . $value . $quote;
    }
    return $out . ($m[3] !== '' && !$void ? '/>' : '>');
}

function s111_pretty_attr(string $attrs, string $name): ?string
{
    $ws = S111_PRETTY_WS;
    return preg_match("/(?:^|$ws)$name$ws*=$ws*(?:\"([^\"]*)\"|'([^']*)'|([^ \\t\\n\\r\\f>]+))/i", $attrs, $m)
        ? ($m[1] ?? '') . ($m[2] ?? '') . ($m[3] ?? '')
        : null;
}

function s111_pretty_mark(S111_Pretty_Node $n, string $html, array $hints, array $sets, array $anc = array(), array $parent = array()): void
{
    $ws = S111_PRETTY_WS;
    $n->hasraw = false;
    $n->hard = false;
    $elements = 0;
    $words = 0;
    foreach ($n->kids as $k) {
        if ($k->t !== 'el') {
            $words += $k->t === 'text' ? strlen(trim(substr($html, $k->start, $k->end - $k->start))) : 0;
            continue;
        }
        $elements++;
        $cls = preg_split("/$ws+/", trim((string) s111_pretty_attr($k->open, 'class')), -1, PREG_SPLIT_NO_EMPTY);
        $style = (string) s111_pretty_attr($k->open, 'style');
        $sdisp = preg_match("/(?:^|;|$ws)display$ws*:$ws*([a-z-]+)/i", $style, $sm) ? strtolower($sm[1]) : '';

        $inline = $sdisp !== '' && !isset(S111_PRETTY_DISPLAY_BLOCK[$sdisp]);
        $blockish = $sdisp !== '' && isset(S111_PRETTY_DISPLAY_BLOCK[$sdisp]);
        $flex = $sdisp !== '' && isset(S111_PRETTY_DISPLAY_FLEX[$sdisp]) && $sdisp !== 'none';
        $flex_ok = $sdisp === '' || $flex;
        $box = isset(S111_PRETTY_BOX[$k->tag]) || isset(S111_PRETTY_DISPLAY_BOX[$sdisp]);
        $styled = false;
        $raw = isset($hints['raw_tag'][$k->tag]) || preg_match("/white-space$ws*:$ws*(pre|break-spaces)/i", $style);
        foreach ($cls as $c) {
            $raw = $raw || isset($hints['raw'][$c]);
            if ($sdisp !== '' || !isset($hints['disp'][$c]) || array_keys($hints['disp'][$c]) === array('none')) {
                continue;
            }
            $inline = $inline || isset($sets['inline'][$c]);
            $blockish = $blockish || isset($sets['blockish'][$c]);
            $flex_ok = $flex_ok && isset($sets['flex'][$c]);
            $flex = $flex || isset($sets['flex'][$c]);
            $box = ($box || !$styled) && isset($sets['box'][$c]);
            $styled = true;
        }
        if (!$inline && $sdisp === '' && isset($hints['tag_inline'][$k->tag])) {
            foreach ($hints['tag_inline'][$k->tag] as $ctx => $_) {
                $match = true;
                foreach ($ctx === '*' ? array() : explode(' ', (string) $ctx) as $c) {
                    $match = $match && (isset($anc[$c]) || (!isset($sets['doc'][$c]) && isset($hints['js'][$c])));
                }
                if ($match) {
                    $inline = true;
                    break;
                }
            }
        }
        if ($sdisp === '' && isset($hints['tag_box'][$k->tag]) && !array_intersect_key(array_flip($cls), $hints['disp'])) {
            $by_tag = s111_pretty_tag_box($hints['tag_box'][$k->tag], $anc, $parent);
            if ($by_tag !== '') {
                $inline = !isset(S111_PRETTY_DISPLAY_BLOCK[$by_tag]);
                $blockish = !$inline;
                $flex = $flex_ok = isset(S111_PRETTY_DISPLAY_FLEX[$by_tag]);
                $box = true;
            }
        }
        $k->block = isset(S111_PRETTY_HIDDEN[$k->tag]) || (!$inline && ($blockish || isset(S111_PRETTY_BLOCK[$k->tag])));
        $k->flex = $flex && $flex_ok;
        $k->svg = isset(S111_PRETTY_SVG[$k->tag]);
        $k->box = $k->block || $k->flex || $box || $k->svg || !empty($n->flex);
        $k->raw = $raw || in_array($k->tag, array('pre', 'textarea', 'xmp'), true);
        if ($k->raw || isset($k->inner)) {
            $k->expand = $k->hard = false;
            $k->hasraw = true;
        } else {
            $own = array($k->tag => 1);
            $sub = $anc + $own;
            foreach ($cls as $c) {
                $sub[$c] = $sub['.' . $c] = $own['.' . $c] = 1;
            }
            s111_pretty_mark($k, $html, $hints, $sets, $sub, $own);
        }
        $n->hasraw = $n->hasraw || $k->hasraw;
        $n->hard = $n->hard || $k->block || $k->hard;
    }
    if ($n->t === 'root') {
        $n->expand = $n->block = $n->box = true;
        $n->flex = false;
        return;
    }
    if (!empty($n->svg)) {
        $n->expand = $elements > 0 && $words === 0 && $n->end - $n->start > 120;
        return;
    }
    $n->expand = $n->hard || ($n->box && ($elements ? $n->end - $n->start > 110 : $words > 120));
}

function s111_pretty_inline(S111_Pretty_Node $n, string $html, int $depth): string
{
    $slice = substr($html, $n->start, $n->end - $n->start);
    if ($n->t === 'cm') {
        return s111_pretty_comment($slice);
    }
    if ($n->t !== 'el') {
        return s111_pretty_flat($slice);
    }
    if ($n->raw) {
        return $slice;
    }
    if (isset($n->inner)) {
        return ltrim(s111_pretty_rawtext($n, str_repeat(S111_PRETTY_INDENT, $depth)));
    }
    if ($n->hard) {
        return ltrim(s111_pretty_children($n, $html, $depth));
    }
    $out = '';
    foreach ($n->kids as $k) {
        $out .= s111_pretty_inline($k, $html, $depth);
    }
    if (strlen($out) > 680 && !$n->hasraw) {
        $out = s111_pretty_wrap_inline($out, str_repeat(S111_PRETTY_INDENT, $depth + 1));
    }
    $open = $n->open;
    return $open . (!empty($n->svg) || $n->box ? trim($out) : $out) . $n->close;
}

// Newlines inside tags do not create text nodes between adjacent inline elements.
function s111_pretty_wrap_inline(string $markup, string $pad): string
{
    if (str_contains($markup, "\n") || str_contains($markup, '<script') || str_contains($markup, '<style')) {
        return $markup;
    }
    return preg_replace_callback(
        '~<(?:[^<>"\']|"[^"]*"|\'[^\']*\')+>~',
        static fn ($m) => preg_replace('/^<([a-zA-Z][a-zA-Z0-9:-]*) /', '<$1' . "\n" . $pad, $m[0]),
        $markup
    ) ?? $markup;
}

function s111_pretty_comment(string $comment): string
{
    return str_starts_with($comment, '<!--') && !str_starts_with($comment, '<!--[if') && !str_contains($comment, '<![endif]') ? '' : $comment;
}

function s111_pretty_words(array $pieces, string $pad): string
{
    $words = array('');
    $at = 0;
    foreach ($pieces as [$piece, $is_text]) {
        if (!$is_text) {
            $words[$at] .= $piece;
            continue;
        }
        foreach (explode(' ', $piece) as $i => $part) {
            if ($i > 0) {
                $words[++$at] = '';
            }
            $words[$at] .= $part;
        }
    }
    $lines = array();
    $row = '';
    foreach ($words as $word) {
        if ($word === '') {
            continue;
        }
        if ($row !== '' && strlen($pad) + strlen($row) + strlen($word) >= S111_PRETTY_WIDTH) {
            $lines[] = $pad . $row;
            $row = '';
        }
        $row .= ($row === '' ? '' : ' ') . $word;
    }
    $lines[] = $pad . $row;
    return implode("\n", $lines);
}

function s111_pretty_flat(string $s): string
{
    return preg_replace('/[ \t\n\r\f]+/', ' ', $s);
}

function s111_pretty_json(string $json, string $pad): ?string
{
    $data = json_decode(trim($json));
    if ($data === null && strtolower(trim($json)) !== 'null') {
        return null;
    }
    $out = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($out === false) {
        return null;
    }
    $out = str_replace('</', '<\/', $out);
    $out = preg_replace_callback('/^((?: {4})+)/m', fn ($m) => str_repeat(S111_PRETTY_INDENT, intdiv(strlen($m[1]), 4)), $out);
    return $pad . str_replace("\n", "\n" . $pad, $out);
}

function s111_pretty_css(string $css, string $pad): string
{
    $lines = array();
    $line = '';
    $depth = 0;
    $paren = 0;
    $len = strlen($css);
    $push = function () use (&$line, &$lines, &$depth) {
        $t = trim(preg_replace('/[ \t\n\r\f]+/', ' ', $line));
        if ($t !== '') {
            $lines[] = str_repeat(S111_PRETTY_INDENT, $depth) . $t;
        }
        $line = '';
    };
    for ($i = 0; $i < $len; $i++) {
        $ch = $css[$i];
        if ($ch === '/' && ($css[$i + 1] ?? '') === '*') {
            $end = strpos($css, '*/', $i + 2);
            $end = $end === false ? $len : $end + 2;
            $push();
            $lines[] = str_repeat(S111_PRETTY_INDENT, $depth) . substr($css, $i, $end - $i);
            $i = $end - 1;
            continue;
        }
        if ($ch === '"' || $ch === "'") {
            $j = $i + 1;
            while ($j < $len && $css[$j] !== $ch) {
                $j += $css[$j] === '\\' ? 2 : 1;
            }
            $line .= substr($css, $i, $j - $i + 1);
            $i = $j;
            continue;
        }
        if ($ch === '(') {
            $paren++;
        } elseif ($ch === ')') {
            $paren = max(0, $paren - 1);
        }
        if ($paren > 0) {
            $line .= $ch;
        } elseif ($ch === '{') {
            $parts = preg_split('/,(?![^(\[]*[)\]])(?=(?:[^"\']*["\'][^"\']*["\'])*[^"\']*$)/', $line);
            $last = trim((string) array_pop($parts));
            foreach ($parts as $p) {
                $line = trim($p) . ',';
                $push();
            }
            $line = $last . ' {';
            $push();
            $depth++;
        } elseif ($ch === '}') {
            $push();
            $depth = max(0, $depth - 1);
            $lines[] = str_repeat(S111_PRETTY_INDENT, $depth) . '}';
        } elseif ($ch === ';') {
            $line .= ';';
            $push();
        } else {
            $line .= $ch;
        }
    }
    $push();
    return $pad . implode("\n" . $pad, $lines);
}

function s111_pretty_js_tokens(string $js): ?array
{
    $toks = array();
    $len = strlen($js);
    $i = 0;
    $prev = null;
    $regex_ok = function ($prev): bool {
        if ($prev === null) {
            return true;
        }
        [$t, $x] = $prev;
        if ($t === 'id') {
            return in_array($x, array('return', 'typeof', 'instanceof', 'in', 'of', 'new', 'delete', 'void', 'throw', 'case', 'do', 'else', 'yield', 'await'), true);
        }
        if ($t === 'p') {
            return !in_array($x, array(')', ']', '++', '--'), true);
        }
        return false;
    };
    $tpl = function (int $i) use ($js, $len, &$tpl): int {
        $i++;
        while ($i < $len) {
            $c = $js[$i];
            if ($c === '\\') {
                $i += 2;
                continue;
            }
            if ($c === '`') {
                return $i + 1;
            }
            if ($c === '$' && ($js[$i + 1] ?? '') === '{') {
                $depth = 1;
                $i += 2;
                while ($i < $len && $depth > 0) {
                    $c = $js[$i];
                    if ($c === '"' || $c === "'") {
                        $j = $i + 1;
                        while ($j < $len && $js[$j] !== $c && $js[$j] !== "\n") {
                            $j += $js[$j] === '\\' ? 2 : 1;
                        }
                        $i = $j + 1;
                        continue;
                    }
                    if ($c === '`') {
                        $i = $tpl($i);
                        if ($i < 0) {
                            return -1;
                        }
                        continue;
                    }
                    $depth += $c === '{' ? 1 : ($c === '}' ? -1 : 0);
                    $i++;
                }
                continue;
            }
            $i++;
        }
        return -1;
    };
    $puncts = array('>>>=', '...', '===', '!==', '**=', '<<=', '>>=', '>>>', '&&=', '||=', '??=', '=>', '==', '!=', '<=', '>=', '&&', '||', '??', '?.', '++', '--', '+=', '-=', '*=', '/=', '%=', '&=', '|=', '^=', '<<', '>>', '**');
    while ($i < $len) {
        $c = $js[$i];
        if (strpos(" \t\n\r\f\v", $c) !== false) {
            $j = $i + strspn($js, " \t\n\r\f\v", $i);
            $toks[] = array('ws', substr($js, $i, $j - $i));
            $i = $j;
            continue;
        }
        if ($c === '/' && ($js[$i + 1] ?? '') === '/') {
            $j = strpos($js, "\n", $i);
            $j = $j === false ? $len : $j;
            $toks[] = array('lc', rtrim(substr($js, $i, $j - $i), "\r"));
            $i = $j;
            continue;
        }
        if ($c === '/' && ($js[$i + 1] ?? '') === '*') {
            $j = strpos($js, '*/', $i + 2);
            if ($j === false) {
                return null;
            }
            $toks[] = array('cm', substr($js, $i, $j + 2 - $i));
            $i = $j + 2;
            continue;
        }
        if ($c === '"' || $c === "'") {
            $j = $i + 1;
            while ($j < $len && $js[$j] !== $c) {
                if ($js[$j] === "\n") {
                    return null;
                }
                $j += $js[$j] === '\\' ? 2 : 1;
            }
            if ($j >= $len) {
                return null;
            }
            $toks[] = $prev = array('str', substr($js, $i, $j + 1 - $i));
            $i = $j + 1;
            continue;
        }
        if ($c === '`') {
            $j = $tpl($i);
            if ($j < 0) {
                return null;
            }
            $toks[] = $prev = array('tpl', substr($js, $i, $j - $i));
            $i = $j;
            continue;
        }
        if ($c === '/' && $regex_ok($prev)) {
            $j = $i + 1;
            $class = false;
            while ($j < $len) {
                $d = $js[$j];
                if ($d === "\n") {
                    return null;
                }
                if ($d === '\\') {
                    $j += 2;
                    continue;
                }
                if ($d === '[') {
                    $class = true;
                } elseif ($d === ']') {
                    $class = false;
                } elseif ($d === '/' && !$class) {
                    break;
                }
                $j++;
            }
            if ($j >= $len) {
                return null;
            }
            $j++;
            $j += strspn($js, 'dgimsuvy', $j);
            $toks[] = $prev = array('re', substr($js, $i, $j - $i));
            $i = $j;
            continue;
        }
        if (preg_match('/\G[A-Za-z_$\x80-\xff][\w$\x80-\xff]*/', $js, $m, 0, $i)) {
            $toks[] = $prev = array('id', $m[0]);
            $i += strlen($m[0]);
            continue;
        }
        if (preg_match('/\G(?:\d|\.\d)[\w.]*/', $js, $m, 0, $i)) {
            $toks[] = $prev = array('num', $m[0]);
            $i += strlen($m[0]);
            continue;
        }
        $p = $c;
        foreach ($puncts as $cand) {
            if (substr_compare($js, $cand, $i, strlen($cand)) === 0) {
                $p = $cand;
                break;
            }
        }
        $toks[] = $prev = array('p', $p);
        $i += strlen($p);
    }
    return $toks;
}

function s111_pretty_js(string $js, string $pad): ?string
{
    $toks = s111_pretty_js_tokens($js);
    if ($toks === null) {
        return null;
    }
    $sig = array();
    foreach ($toks as $i => $t) {
        if ($t[0] !== 'ws' && $t[0] !== 'cm' && $t[0] !== 'lc') {
            $sig[] = $i;
        }
    }
    $kind = $match = $stack = array();
    $pos = array_flip($sig);
    foreach ($sig as $n => $i) {
        if ($toks[$i][0] !== 'p') {
            continue;
        }
        if ($toks[$i][1] === '{') {
            $stack[] = $n;
        } elseif ($toks[$i][1] === '}' && $stack) {
            $o = array_pop($stack);
            $match[$o] = $n;
            $span = 0;
            $semi = false;
            for ($k = $o + 1; $k < $n; $k++) {
                $span += strlen($toks[$sig[$k]][1]);
                $semi = $semi || ($toks[$sig[$k]][0] === 'p' && $toks[$sig[$k]][1] === ';');
                if ($span > 60) {
                    break;
                }
            }
            $before = $o > 0 ? $toks[$sig[$o - 1]] : null;
            $object = $before && (($before[0] === 'p' && in_array($before[1], array('=', '(', ',', ':', '[', '?', '||', '&&', '??', '!', '...'), true))
                || ($before[0] === 'id' && in_array($before[1], array('return', 'typeof', 'yield', 'await', 'in', 'of', 'case'), true)));
            $kind[$o] = ($span <= 60 && !$semi) ? 'inline' : ($object ? 'object' : 'block');
            $kind[$n] = $kind[$o];
        }
    }

    $in = S111_PRETTY_INDENT;
    $lines = array();
    $line = '';
    $depth = 0;
    $open = array();
    $nl = function () use (&$line, &$lines, &$depth, $in, $pad) {
        $t = trim($line);
        if ($t !== '') {
            $lines[] = $pad . str_repeat($in, max(0, $depth)) . $t;
        }
        $line = '';
    };
    $count = count($toks);
    $n = -1;
    for ($i = 0; $i < $count; $i++) {
        [$type, $text] = $toks[$i];
        if ($type === 'ws') {
            if ($line !== '' && substr($line, -1) !== ' ') {
                $line .= ' ';
            }
            continue;
        }
        if ($type === 'lc') {
            $line .= $text;
            $nl();
            continue;
        }
        if ($type === 'cm') {
            $line .= $text;
            continue;
        }
        $n = $pos[$i];
        $next = isset($sig[$n + 1]) ? $toks[$sig[$n + 1]] : null;
        if ($type !== 'p') {
            $line .= $text;
            continue;
        }
        switch ($text) {
            case '(':
                $prevtok = $n > 0 ? $toks[$sig[$n - 1]] : null;
                $open[] = ($prevtok && $prevtok[0] === 'id' && $prevtok[1] === 'for') ? 'for' : '(';
                $line .= $text;
                break;
            case '[':
                $open[] = '[';
                $line .= $text;
                break;
            case ')':
            case ']':
                array_pop($open);
                $line .= $text;
                break;
            case '{':
                $k = $kind[$n] ?? 'inline';
                $open[] = $k;
                $line .= '{';
                if ($k !== 'inline') {
                    $nl();
                    $depth++;
                }
                break;
            case '}':
                $k = $kind[$n] ?? 'inline';
                array_pop($open);
                if ($k === 'inline') {
                    $line .= '}';
                    break;
                }
                $nl();
                $depth--;
                $line = '}';
                $glue = $next && (($next[0] === 'p' && in_array($next[1], array(')', ']', ',', ';', '.', '?.', '(', '[', ':', '?', '=', '||', '&&', '??', '+', '-', '*', '/', '%', '===', '!==', '==', '!=', '<', '>', '<=', '>=', '`'), true))
                    || ($next[0] === 'id' && in_array($next[1], array('else', 'catch', 'finally', 'while', 'instanceof', 'in', 'of'), true))
                    || $next[0] === 'tpl');
                if (!$glue) {
                    $nl();
                }
                break;
            case ';':
                $line .= ';';
                if (end($open) !== 'for') {
                    $nl();
                }
                break;
            case ',':
                $line .= ',';
                if (end($open) === 'object') {
                    $nl();
                }
                break;
            default:
                $line .= $text;
        }
    }
    $nl();
    return implode("\n", $lines);
}

function s111_pretty_rawtext(S111_Pretty_Node $el, string $pad): string
{
    $inner = $el->inner;
    if (trim($inner) === '') {
        return $pad . $el->open . $el->close;
    }
    $in = $pad . S111_PRETTY_INDENT;
    $wrap = fn (string $body) => $pad . $el->open . "\n" . $body . "\n" . $pad . $el->close;
    if ($el->tag === 'style') {
        return $wrap(s111_pretty_css(preg_replace('~/\*.*?\*/~s', '', $inner), $in));
    }
    if ($el->tag === 'noscript') {
        return $wrap($in . trim(s111_pretty_flat($inner)));
    }
    if ($el->tag !== 'script') {
        return $pad . $el->open . ($el->tag === 'title' ? trim(s111_pretty_flat($inner)) : $inner) . $el->close;
    }
    $type = strtolower((string) s111_pretty_attr($el->open, 'type'));
    if ($type !== '' && (str_contains($type, 'json') || $type === 'importmap' || $type === 'speculationrules')) {
        $json = s111_pretty_json($inner, $in);
        return $json === null ? $pad . $el->open . $inner . $el->close : $wrap($json);
    }
    $inner = trim(preg_replace('~^//[#@] source(?:URL|MappingURL)=[^\n]*$~m', '', $inner), "\r\n");
    if (trim($inner) === '') {
        return $pad . $el->open . $el->close;
    }
    if (preg_match('~^\s*(var|let|const)\s+([\w$]+)\s*=\s*(\{.*\}|\[.*\])\s*;?\s*$~s', $inner, $m)) {
        $json = s111_pretty_json($m[3], '');
        if ($json !== null) {
            return $wrap($in . $m[1] . ' ' . $m[2] . ' = ' . str_replace("\n", "\n" . $in, $json) . ';');
        }
    }
    $rows = explode("\n", str_replace("\r", '', rtrim($inner)));
    if (max(array_map('strlen', $rows)) > 160 && ($js = s111_pretty_js($inner, $in)) !== null) {
        return $wrap($js);
    }
    if (str_contains($inner, '`')) {
        return $wrap(rtrim($inner));
    }
    $shift = array_map(fn ($row) => strspn($row, " \t"), array_filter(array_slice($rows, 1), fn ($row) => trim($row) !== ''));
    $first = strspn($rows[0], " \t");
    $cut = $shift ? min(min($shift), $first ?: PHP_INT_MAX) : $first;
    foreach ($rows as $i => $row) {
        $rows[$i] = trim($row) === '' ? '' : $in . substr($row, min($cut, strspn($row, " \t")));
    }
    return $wrap(implode("\n", $rows));
}

function s111_pretty_node(S111_Pretty_Node $n, string $html, int $depth): string
{
    $pad = str_repeat(S111_PRETTY_INDENT, $depth);
    if ($n->t === 'cm') {
        $comment = s111_pretty_comment(substr($html, $n->start, $n->end - $n->start));
        return $comment === '' ? '' : $pad . $comment;
    }
    if ($n->t !== 'el') {
        return s111_pretty_words(array(array(s111_pretty_flat(substr($html, $n->start, $n->end - $n->start)), true)), $pad);
    }
    if (isset($n->inner)) {
        return s111_pretty_rawtext($n, $pad);
    }
    if ($n->raw || !$n->expand) {
        return $pad . s111_pretty_inline($n, $html, $depth);
    }
    return s111_pretty_children($n, $html, $depth);
}

function s111_pretty_children(S111_Pretty_Node $n, string $html, int $depth): string
{
    $pad = str_repeat(S111_PRETTY_INDENT, $depth);
    $root = $n->t === 'root';
    $kd = $root || $n->tag === 'html' ? $depth : $depth + 1;
    $kpad = str_repeat(S111_PRETTY_INDENT, $kd);
    $flex = !empty($n->flex);
    $units = array();
    $run = array();
    $lead = $trail = false;
    $last = count($n->kids) - 1;
    foreach ($n->kids as $i => $k) {
        $text = $k->t === 'el' ? '' : substr($html, $k->start, $k->end - $k->start);
        if ($k->t === 'cm' && s111_pretty_comment($text) === '') {
            continue;
        }
        if ($k->t === 'text' && trim($text) === '') {
            if ($run) {
                $units[] = $run;
                $run = array();
            }
            $lead = $lead || $i === 0;
            $trail = $trail || $i === $last;
            continue;
        }
        if ($flex || !empty($n->svg) || ($k->t === 'cm' ? $n->box : ($k->t === 'el' && ($k->block || ($k->hard && !$k->box))))) {
            if ($run) {
                $units[] = $run;
                $run = array();
            }
            $units[] = $k;
            continue;
        }
        $run[] = $k;
    }
    if ($run) {
        $units[] = $run;
    }

    $lines = array();
    $head = $tail = '';
    $count = count($units);
    foreach ($units as $ui => $unit) {
        if (!is_array($unit)) {
            $line = s111_pretty_node($unit, $html, $kd);
            if ($n->t === 'el' && $n->tag === 'html' && $lines) {
                $lines[] = '';
            }
            $lines[] = $line;
            continue;
        }
        $glued = !$n->box && (($ui === 0 && !$lead) || ($ui === $count - 1 && !$trail));
        if (!$glued && count($unit) === 1) {
            $lines[] = s111_pretty_node($unit[0], $html, $kd);
            continue;
        }
        $pieces = array();
        foreach ($unit as $k) {
            $pieces[] = array(s111_pretty_inline($k, $html, $kd), $k->t === 'text');
        }
        $piece = implode('', array_column($pieces, 0));
        if (strlen($piece) > 680 && !$n->hasraw && !str_contains($piece, "\n")) {
            foreach ($pieces as $index => [$part, $text]) {
                if (!$text) {
                    $pieces[$index][0] = s111_pretty_wrap_inline($part, $kpad . S111_PRETTY_INDENT);
                }
            }
            $piece = implode('', array_column($pieces, 0));
        }
        if (!$glued) {
            $lines[] = s111_pretty_words($pieces, $kpad);
        } elseif ($ui === 0 && !$lead) {
            $head = rtrim($piece);
        } else {
            $tail = ltrim($piece);
        }
    }
    if ($root) {
        return implode("\n", array_filter($lines, fn ($line) => $line !== ''));
    }
    if (!$lines) {
        return $pad . $n->open . $head . $tail . $n->close;
    }
    return $pad . $n->open . $head . "\n" . implode("\n", $lines) . "\n" . ($tail !== '' ? $kpad . $tail . $n->close : $pad . $n->close);
}

function s111_pretty_html_string(string $html, array $hints = array()): string
{
    if (preg_match_all('~<style\b[^>]*>(.*?)</style>~is', $html, $sm)) {
        $hints = s111_pretty_css_hints(implode("\n", $sm[1]), $hints);
    }
    if (preg_match_all('~<script\b[^>]*>(.*?)</script>~is', $html, $jm)) {
        $hints = s111_pretty_js_hints(implode("\n", $jm[1]), $hints);
    }
    $hints = s111_pretty_css_hints('', $hints);
    $root = s111_pretty_parse($html);
    $sets = s111_pretty_sets($hints);
    $sets['doc'] = array();
    if (preg_match_all('/\sclass\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i', $html, $cm)) {
        foreach (preg_split('/\s+/', implode(' ', $cm[1]) . ' ' . implode(' ', $cm[2]), -1, PREG_SPLIT_NO_EMPTY) as $c) {
            $sets['doc'][$c] = 1;
        }
    }
    s111_pretty_mark($root, $html, $hints, $sets);
    return s111_pretty_children($root, $html, 0) . "\n";
}

function s111_pretty_theme_hints(): array
{
    $files = array_merge(
        glob(get_stylesheet_directory() . '/assets/css/*.css') ?: array(),
        glob(get_stylesheet_directory() . '/inc/modules/*/*.css') ?: array(),
        glob(get_template_directory() . '/assets/css/*.css') ?: array(),
        glob(get_template_directory() . '/assets/css/*/*.css') ?: array(),
        array(ABSPATH . WPINC . '/css/dist/block-library/style.min.css'),
        glob(get_stylesheet_directory() . '/assets/js/*.js') ?: array(),
        glob(get_stylesheet_directory() . '/inc/modules/*/*.js') ?: array(),
        glob(get_template_directory() . '/assets/js/*.js') ?: array()
    );
    $sig = __FILE__ . @filemtime(__FILE__);
    foreach ($files as $f) {
        $sig .= $f . @filemtime($f);
    }
    $sig = md5($sig);
    $cached = get_transient('s111_pretty_hints');
    if (is_array($cached) && ($cached['sig'] ?? '') === $sig) {
        return $cached['hints'];
    }
    $hints = array();
    foreach ($files as $f) {
        if (is_readable($f)) {
            $hints = substr($f, -3) === '.js'
                ? s111_pretty_js_hints((string) file_get_contents($f), $hints)
                : s111_pretty_css_hints((string) file_get_contents($f), $hints);
        }
    }
    $hints = s111_pretty_css_hints('', $hints);
    set_transient('s111_pretty_hints', array('sig' => $sig, 'hints' => $hints), DAY_IN_SECONDS);
    return $hints;
}

function s111_pretty_enabled(): bool
{
    if (defined('S111_PRETTY_HTML') && !S111_PRETTY_HTML) {
        return false;
    }
    if (is_admin() || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)
        || (defined('XMLRPC_REQUEST') && XMLRPC_REQUEST) || (defined('WP_CLI') && WP_CLI)
        || (did_action('wp') && (is_feed() || is_robots() || is_embed())) || isset($_GET['customize_changeset_uuid'])) {
        return false;
    }
    return (bool) apply_filters('s111_pretty_html', true);
}

function s111_pretty_fits(int $size): bool
{
    $limit = wp_convert_hr_to_bytes((string) ini_get('memory_limit'));
    return $limit <= 0 || memory_get_usage() + 28 * $size <= 0.7 * $limit;
}

function s111_pretty_buffer(string $buffer, int $phase): string
{
    static $acc = '';
    if ($phase & PHP_OUTPUT_HANDLER_CLEAN) {
        $acc = '';
        return '';
    }
    $acc .= $buffer;
    if (!($phase & PHP_OUTPUT_HANDLER_FINAL)) {
        return '';
    }
    $html = $acc;
    $acc = '';
    foreach (headers_list() as $h) {
        if (stripos($h, 'content-type:') === 0 && stripos($h, 'text/html') === false) {
            return $html;
        }
    }
    if (!preg_match('/^[ \t\n\r\f]*(<!doctype html|<html)/i', $html)) {
        return $html;
    }
    if (!s111_pretty_fits(strlen($html))) {
        return $html;
    }
    try {
        return s111_pretty_html_string($html, s111_pretty_theme_hints());
    } catch (Throwable) {
        return $html;
    }
}

add_action('template_redirect', function () {
    if (s111_pretty_enabled()) {
        ob_start('s111_pretty_buffer');
    }
}, -1000);

function s111_pretty_rest(): bool
{
    return !(defined('S111_PRETTY_HTML') && !S111_PRETTY_HTML) && apply_filters('s111_pretty_html', true);
}
add_filter('rest_post_dispatch', function ($response) {
    $data = $response instanceof WP_REST_Response ? $response->get_data() : null;
    if (is_array($data) && is_string($data['html'] ?? null) && $data['html'] !== '' && s111_pretty_rest() && s111_pretty_fits(strlen($data['html']))) {
        try {
            $data['html'] = rtrim(s111_pretty_html_string($data['html'], s111_pretty_theme_hints()));
            $response->set_data($data);
        } catch (Throwable) {
            return $response;
        }
    }
    return $response;
}, 100);
add_filter('rest_json_encode_options', fn ($options) => s111_pretty_rest() ? $options | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE : $options);

function s111_pretty_unmin_src($src)
{
    if (!is_string($src) || !preg_match('~\.min\.(css|js)(\?|$)~', $src) || is_admin() || (defined('S111_PRETTY_HTML') && !S111_PRETTY_HTML)) {
        return $src;
    }
    $base = preg_replace('~^https?:~', '', site_url('/'));
    $rel = preg_replace('~^(https?:)?' . preg_quote($base, '~') . '~', '', strtok($src, '?'), 1, $hit);
    if (!$hit && str_starts_with($src, '/') && !str_starts_with($src, '//')) {
        $rel = ltrim(strtok($src, '?'), '/');
        $hit = 1;
    }
    if (!$hit) {
        return $src;
    }
    $plain = preg_replace('~\.min\.(css|js)$~', '.$1', $rel);
    if (!is_file(ABSPATH . $plain)) {
        return $src;
    }
    return str_replace(basename($rel), basename($plain), $src);
}
add_filter('style_loader_src', 's111_pretty_unmin_src', 1000);
add_filter('script_loader_src', 's111_pretty_unmin_src', 1000);

