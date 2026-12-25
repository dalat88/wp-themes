<?php
defined('ABSPATH') || exit;

function s216_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s216_contact_form(), 'ttl' => -1);
}
