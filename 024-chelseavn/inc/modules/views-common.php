<?php
defined('ABSPATH') || exit;

function s275_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s275_contact_form(), 'ttl' => -1);
}
