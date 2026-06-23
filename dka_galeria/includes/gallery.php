<?php

declare(strict_types=1);

require_once __DIR__ . '/database.php';

class Gallery
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getDB();
    }

    public function getFolders(): array
    {
        $stmt = $this->db->query(
            "
            SELECT
                folder,
                COUNT(*) total
            FROM images
            GROUP BY folder
            ORDER BY folder DESC
            "
        );

        return $stmt->fetchAll();
    }

    public function getImages(
        int $page = 1,
        string $search = '',
        string $folder = ''
    ): array {

        $offset =
            ($page - 1)
            * ITEMS_PER_PAGE;

        $where = [];
        $params = [];

        if ($search !== '') {

            $where[] =
                'filename LIKE ?';

            $params[] =
                '%' . $search . '%';
        }

        if ($folder !== '') {

            $where[] =
                'folder = ?';

            $params[] =
                $folder;
        }

        $sql = "
            SELECT *
            FROM images
        ";

        if ($where) {

            $sql .=
                ' WHERE '
                . implode(
                    ' AND ',
                    $where
                );
        }

        $sql .= "
            ORDER BY filename
            LIMIT ?
            OFFSET ?
        ";

        $params[] = ITEMS_PER_PAGE;
        $params[] = $offset;

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute(
            $params
        );

        return $stmt->fetchAll();
    }

    public function getTotal(
        string $search = '',
        string $folder = ''
    ): int {

        $where = [];
        $params = [];

        if ($search !== '') {

            $where[] =
                'filename LIKE ?';

            $params[] =
                '%' . $search . '%';
        }

        if ($folder !== '') {

            $where[] =
                'folder = ?';

            $params[] =
                $folder;
        }

        $sql =
            "SELECT COUNT(*) FROM images";

        if ($where) {

            $sql .=
                ' WHERE '
                . implode(
                    ' AND ',
                    $where
                );
        }

        $stmt =
            $this->db->prepare(
                $sql
            );

        $stmt->execute(
            $params
        );

        return (int)
            $stmt->fetchColumn();
    }
}