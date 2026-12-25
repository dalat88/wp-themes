<?php
defined('ABSPATH') || exit;

function s276_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s276_contact_form(), 'ttl' => -1);
}
