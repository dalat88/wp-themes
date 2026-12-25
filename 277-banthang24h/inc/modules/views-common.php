<?php
defined('ABSPATH') || exit;

function s246_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s246_contact_form(), 'ttl' => -1);
}
