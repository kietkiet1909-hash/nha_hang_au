<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

final class MenuModel
{
    public function __construct(private readonly PDO $db) {}

    public function featured(int $limit = 3): array
    {
        return $this->list(null, true, $limit);
    }

    public function list(?int $categoryId = null, bool $featuredOnly = false, ?int $limit = null): array
    {
        $sql = 'SELECT m.id, m.price, m.image_path, m.is_featured, m.is_available,
                       c.id AS category_id, COALESCE(ct.name, c.name) AS category_name,
                       COALESCE(mt.name, m.name) AS name,
                       COALESCE(mt.description, m.description) AS description
                FROM menu_items m
                JOIN categories c ON c.id = m.category_id
                LEFT JOIN menu_item_translations mt ON mt.menu_item_id = m.id AND mt.language_code = :item_lang
                LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.language_code = :category_lang
                WHERE m.is_available = 1';
        $params = [':item_lang' => getCurrentLanguage(), ':category_lang' => getCurrentLanguage()];
        if ($categoryId !== null) {
            $sql .= ' AND c.id = :category_id';
            $params[':category_id'] = $categoryId;
        }
        if ($featuredOnly) {
            $sql .= ' AND m.is_featured = 1';
        }
        $sql .= ' ORDER BY m.sort_order, m.id';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(1, min($limit, 20));
        }
        $statement = $this->db->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function categories(): array
    {
        $statement = $this->db->prepare(
            'SELECT c.id, COALESCE(ct.name, c.name) AS name
             FROM categories c
             LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.language_code = :lang
             ORDER BY c.sort_order, c.id'
        );
        $statement->execute([':lang' => getCurrentLanguage()]);
        return $statement->fetchAll();
    }

    public function adminCategories(): array
    {
        $statement = $this->db->prepare(
            'SELECT c.id, COALESCE(ct.name, c.name) AS name
             FROM categories c
             LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.language_code = :lang
             ORDER BY c.sort_order, c.id'
        );
        $statement->execute([':lang' => getCurrentLanguage()]);
        return $statement->fetchAll();
    }

    public function adminList(): array
    {
        $statement = $this->db->prepare(
            'SELECT m.id, m.name, m.price, m.is_available, m.is_featured,
                    COALESCE(ct.name, c.name) AS category_name
             FROM menu_items m
             JOIN categories c ON c.id = m.category_id
             LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.language_code = :lang
             ORDER BY m.sort_order, m.id'
        );
        $statement->execute([':lang' => getCurrentLanguage()]);
        return $statement->fetchAll();
    }

    public function countAvailable(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM menu_items WHERE is_available = 1')->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM menu_items WHERE id = :id');
        $statement->execute([':id' => $id]);
        $item = $statement->fetch();
        return $item ?: null;
    }

    public function save(?int $id, array $data): void
    {
        $ownsTransaction = !$this->db->inTransaction();
        if ($ownsTransaction) {
            $this->db->beginTransaction();
        }
        try {
            if ($id === null) {
                $statement = $this->db->prepare(
                    'INSERT INTO menu_items (category_id, name, description, price, is_featured, is_available)
                     VALUES (:category_id, :name, :description, :price, :is_featured, :is_available)'
                );
            } else {
                $exists = $this->db->prepare('SELECT 1 FROM menu_items WHERE id = :id');
                $exists->execute([':id' => $id]);
                if (!$exists->fetchColumn()) {
                    throw new \RuntimeException('Menu item does not exist.');
                }
                $statement = $this->db->prepare(
                    'UPDATE menu_items SET category_id = :category_id, name = :name, description = :description,
                     price = :price, is_featured = :is_featured, is_available = :is_available WHERE id = :id'
                );
                $statement->bindValue(':id', $id, PDO::PARAM_INT);
            }
            $statement->bindValue(':category_id', (int) $data['category_id'], PDO::PARAM_INT);
            $statement->bindValue(':name', $data['name']);
            $statement->bindValue(':description', $data['description']);
            $statement->bindValue(':price', $data['price']);
            $statement->bindValue(':is_featured', (int) $data['is_featured'], PDO::PARAM_INT);
            $statement->bindValue(':is_available', (int) $data['is_available'], PDO::PARAM_INT);
            $statement->execute();
            $itemId = $id ?? (int) $this->db->lastInsertId();

            foreach (['en', 'ja'] as $language) {
                $translation = $data['translations'][$language] ?? ['name' => '', 'description' => ''];
                if ($translation['name'] === '') {
                    $delete = $this->db->prepare(
                        'DELETE FROM menu_item_translations WHERE menu_item_id = :id AND language_code = :language'
                    );
                    $delete->execute([':id' => $itemId, ':language' => $language]);
                    continue;
                }
                $upsert = $this->db->prepare(
                    'INSERT INTO menu_item_translations (menu_item_id, language_code, name, description)
                     VALUES (:id, :language, :name, :description)
                     ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)'
                );
                $upsert->execute([
                    ':id' => $itemId,
                    ':language' => $language,
                    ':name' => $translation['name'],
                    ':description' => $translation['description'] ?: null,
                ]);
            }
            if ($ownsTransaction) {
                $this->db->commit();
            }
        } catch (\Throwable $exception) {
            if ($ownsTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }
    }

    public function translations(int $id): array
    {
        $statement = $this->db->prepare(
            'SELECT language_code, name, description FROM menu_item_translations WHERE menu_item_id = :id'
        );
        $statement->execute([':id' => $id]);
        $translations = [];
        foreach ($statement->fetchAll() as $row) {
            $translations[$row['language_code']] = $row;
        }
        return $translations;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM menu_items WHERE id = :id');
        $statement->execute([':id' => $id]);
        return $statement->rowCount() > 0;
    }
}
