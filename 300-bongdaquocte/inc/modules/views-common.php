<?php
defined('ABSPATH') || exit;

function s258_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s258_contact_form(), 'ttl' => -1);
}
