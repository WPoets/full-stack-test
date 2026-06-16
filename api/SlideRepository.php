<?php
/**
 * Data-access layer for tabs and slides. All queries use bound parameters
 * (no string concatenation of user input) to prevent SQL injection.
 */

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

final class SlideRepository
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connection();
    }

    /* ----------------------------- Tabs ------------------------------ */

    /** @return array<int,array<string,mixed>> */
    public function allTabs(): array
    {
        $stmt = $this->db->query(
            'SELECT id, name, icon, sort_order FROM tabs ORDER BY sort_order, id'
        );
        return $stmt->fetchAll();
    }

    /**
     * Full nested structure the public page needs in one round-trip:
     * tabs, each with its ordered list of slides.
     *
     * @return array<int,array<string,mixed>>
     */
    public function tabsWithSlides(): array
    {
        $tabs = $this->allTabs();
        if ($tabs === []) {
            return [];
        }

        $slides = $this->db
            ->query('SELECT * FROM slides ORDER BY tab_id, sort_order, id')
            ->fetchAll();

        $byTab = [];
        foreach ($slides as $slide) {
            $byTab[(int) $slide['tab_id']][] = $slide;
        }

        foreach ($tabs as &$tab) {
            $tab['slides'] = $byTab[(int) $tab['id']] ?? [];
        }
        unset($tab);

        return $tabs;
    }

    /* ---------------------------- Slides ----------------------------- */

    /** @return array<int,array<string,mixed>> */
    public function allSlides(): array
    {
        $stmt = $this->db->query(
            'SELECT s.*, t.name AS tab_name
               FROM slides s
               JOIN tabs t ON t.id = s.tab_id
           ORDER BY s.tab_id, s.sort_order, s.id'
        );
        return $stmt->fetchAll();
    }

    /**
     * One page of slides (server-side pagination — scales to large tables
     * because only `limit` rows are ever materialised).
     *
     * @return array<int,array<string,mixed>>
     */
    public function pageOfSlides(int $limit, int $offset): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, t.name AS tab_name
               FROM slides s
               JOIN tabs t ON t.id = s.tab_id
           ORDER BY s.tab_id, s.sort_order, s.id
              LIMIT :limit OFFSET :offset'
        );
        // LIMIT/OFFSET must be bound as integers, not strings.
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countSlides(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM slides')->fetchColumn();
    }

    /** @return array<string,mixed>|null */
    public function findSlide(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM slides WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @param array<string,mixed> $data already-validated payload
     * @return int new slide id
     */
    public function createSlide(array $data): int
    {
        // When no explicit position is given, append to the end of the tab so
        // new slides don't jump to the top of the list.
        if ((int) ($data['sort_order'] ?? 0) <= 0) {
            $data['sort_order'] = $this->nextSortOrder((int) $data['tab_id']);
        }

        $stmt = $this->db->prepare(
            'INSERT INTO slides
                (tab_id, eyebrow, title, description, link_text, link_url, image, sort_order)
             VALUES
                (:tab_id, :eyebrow, :title, :description, :link_text, :link_url, :image, :sort_order)'
        );
        $stmt->execute($this->bindable($data));

        return (int) $this->db->lastInsertId();
    }

    /** Next sort_order value for a tab (max + 1, starting at 1). */
    public function nextSortOrder(int $tabId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(MAX(sort_order), 0) + 1 FROM slides WHERE tab_id = :tab_id'
        );
        $stmt->execute([':tab_id' => $tabId]);
        return (int) $stmt->fetchColumn();
    }

    /** @param array<string,mixed> $data already-validated payload */
    public function updateSlide(int $id, array $data): bool
    {
        $params = $this->bindable($data);
        $params[':id'] = $id;

        $stmt = $this->db->prepare(
            'UPDATE slides SET
                tab_id      = :tab_id,
                eyebrow     = :eyebrow,
                title       = :title,
                description = :description,
                link_text   = :link_text,
                link_url    = :link_url,
                image       = :image,
                sort_order  = :sort_order
             WHERE id = :id'
        );
        $stmt->execute($params);

        return $stmt->rowCount() >= 0;
    }

    public function deleteSlide(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM slides WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function tabExists(int $id): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM tabs WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return (bool) $stmt->fetchColumn();
    }

    /** @param array<string,mixed> $data @return array<string,mixed> */
    private function bindable(array $data): array
    {
        return [
            ':tab_id'      => (int) $data['tab_id'],
            ':eyebrow'     => (string) ($data['eyebrow'] ?? ''),
            ':title'       => (string) $data['title'],
            ':description' => (string) $data['description'],
            ':link_text'   => (string) ($data['link_text'] ?? 'Learn More'),
            ':link_url'    => (string) ($data['link_url'] ?? '#'),
            ':image'       => (string) ($data['image'] ?? ''),
            ':sort_order'  => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
