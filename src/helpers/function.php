<?php

function getSupplyStatus(int $quantity): string
{
    if ($quantity <= 0) {
        return 'Out of Stock';
    }

    if ($quantity <= 5) {
        return 'Low Stock';
    }

    return 'Available';
}

function getStatusClass(string $status): string
{
    if ($status === 'Available') {
        return 'badge-green';
    }

    if ($status === 'Low Stock') {
        return 'badge-yellow';
    }

    return 'badge-red';
}

function getTotalQuantity(array $supplies): int
{
    return array_reduce($supplies, function ($carry, $supply) {
        return $carry + $supply['quantity'];
    }, 0);
}

function getAvailableCount(array $supplies): int
{
    return count(array_filter($supplies, function ($supply) {
        return $supply['quantity'] > 0;
    }));
}

function getGroups(array $supplies): array
{
    $groups = array_map(function ($supply) {
        return $supply['group'];
    }, $supplies);

    $groups = array_unique($groups);
    sort($groups);

    return $groups;
}

function filterSupplies(array $supplies, string $group, string $status): array
{
    return array_values(array_filter($supplies, function ($supply) use ($group, $status) {
        $groupMatch = $group === 'all' || $supply['group'] === $group;
        $statusMatch = $status === 'all' || getSupplyStatus($supply['quantity']) === $status;

        return $groupMatch && $statusMatch;
    }));
}

function findSupplyById(array $supplies, int $id): ?array
{
    foreach ($supplies as $supply) {
        if ($supply['id'] === $id) {
            return $supply;
        }
    }

    return null;
}
function searchSupplies(array $supplies, string $keyword): array
{
    $keyword = trim($keyword);

    if ($keyword === '') {
        return $supplies;
    }

    return array_values(array_filter($supplies, function ($supply) use ($keyword) {
        return stripos($supply['name'], $keyword) !== false
            || stripos($supply['group'], $keyword) !== false
            || stripos($supply['brand'], $keyword) !== false;
    }));
}