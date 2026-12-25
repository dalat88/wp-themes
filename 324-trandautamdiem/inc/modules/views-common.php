<?php
defined('ABSPATH') || exit;

function s239_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s239_contact_form(), 'ttl' => -1);
}
