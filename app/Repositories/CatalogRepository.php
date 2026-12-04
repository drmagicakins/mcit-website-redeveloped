<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Repository;

/**
 * Service catalogue: categories and plans. Prices read here are the
 * authoritative server-side prices — the browser never supplies a price.
 */
final class CatalogRepository extends Repository
{
    public function categories(): array
    {
        return $this->fetchAll('SELECT * FROM service_categories WHERE is_active = 1 ORDER BY sort_order, name');
    }

    public function categoryBySlug(string $slug): ?array
    {
        return $this->fetch('SELECT * FROM service_categories WHERE slug = ? AND is_active = 1', [$slug]);
    }

    public function plans(?int $categoryId = null): array
    {
        if ($categoryId !== null) {
            return $this->fetchAll(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM service_plans p JOIN service_categories c ON c.id = p.category_id
                 WHERE p.is_active = 1 AND p.category_id = ? ORDER BY p.sort_order, p.name',
                [$categoryId]
            );
        }
        return $this->fetchAll(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM service_plans p JOIN service_categories c ON c.id = p.category_id
             WHERE p.is_active = 1 ORDER BY c.sort_order, p.sort_order, p.name'
        );
    }

    public function planById(int $id): ?array
    {
        return $this->fetch(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM service_plans p JOIN service_categories c ON c.id = p.category_id
             WHERE p.id = ? AND p.is_active = 1',
            [$id]
        );
    }

    public function planBySlug(string $slug): ?array
    {
        return $this->fetch(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM service_plans p JOIN service_categories c ON c.id = p.category_id
             WHERE p.slug = ? AND p.is_active = 1',
            [$slug]
        );
    }
}
