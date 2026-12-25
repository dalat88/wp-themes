<?php
defined('ABSPATH') || exit;

function s245_view_contact(array $args, string $tail): ?array
{
    return $tail !== '' ? null : array('html' => s245_contact_form(), 'ttl' => -1);
}
