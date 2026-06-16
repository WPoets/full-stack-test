<?php
/**
 * JSON REST API for the "DelphianLogic in Action" module.
 *
 * Routing is query-param based so it runs on a stock XAMPP/MAMP Apache with
 * no .htaccess / mod_rewrite required:
 *
 *   GET    api/?resource=content           -> tabs nested with their slides (public page)
 *   GET    api/?resource=tabs              -> list tabs
 *   GET    api/?resource=slides            -> list slides
 *   GET    api/?resource=slides&id=1       -> single slide
 *   POST   api/?resource=slides            -> create slide   (JSON or form body)
 *   PUT    api/?resource=slides&id=1       -> update slide
 *   DELETE api/?resource=slides&id=1       -> delete slide
 *
 * POST may also carry _method=PUT|DELETE for clients that can't send verbs.
 */

declare(strict_types=1);

require_once __DIR__ . '/SlideRepository.php';

$config = require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

/** Send a JSON response and stop. */
function respond(int $status, $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function fail(int $status, string $message, array $errors = []): void
{
    $body = ['error' => $message];
    if ($errors !== []) {
        $body['fields'] = $errors;
    }
    respond($status, $body);
}

/** Decode the request body (JSON preferred, form-encoded fallback). */
function requestBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw !== '' && $raw !== false) {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }
    return $_POST;
}

/**
 * Validate a slide payload. Returns [cleanData, errors].
 *
 * @return array{0: array<string,mixed>, 1: array<string,string>}
 */
function validateSlide(array $in, SlideRepository $repo): array
{
    $errors = [];

    $tabId = (int) ($in['tab_id'] ?? 0);
    if ($tabId <= 0) {
        $errors['tab_id'] = 'A tab is required.';
    } elseif (!$repo->tabExists($tabId)) {
        $errors['tab_id'] = 'Selected tab does not exist.';
    }

    $title = trim((string) ($in['title'] ?? ''));
    if ($title === '') {
        $errors['title'] = 'Title is required.';
    } elseif (mb_strlen($title) > 255) {
        $errors['title'] = 'Title must be 255 characters or fewer.';
    }

    $description = trim((string) ($in['description'] ?? ''));
    if ($description === '') {
        $errors['description'] = 'Description is required.';
    }

    $linkUrl = trim((string) ($in['link_url'] ?? '#'));
    if ($linkUrl === '') {
        $linkUrl = '#';
    }

    $clean = [
        'tab_id'      => $tabId,
        'eyebrow'     => trim((string) ($in['eyebrow'] ?? '')),
        'title'       => $title,
        'description' => $description,
        'link_text'   => trim((string) ($in['link_text'] ?? 'Learn More')) ?: 'Learn More',
        'link_url'    => $linkUrl,
        'image'       => trim((string) ($in['image'] ?? '')),
        'sort_order'  => (int) ($in['sort_order'] ?? 0),
    ];

    return [$clean, $errors];
}

try {
    $repo     = new SlideRepository();
    $resource = $_GET['resource'] ?? 'content';
    $id       = isset($_GET['id']) ? (int) $_GET['id'] : null;

    // Allow method override for limited clients.
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'POST' && isset($_POST['_method'])) {
        $method = strtoupper((string) $_POST['_method']);
    }

    switch ($resource) {
        case 'content':
            if ($method !== 'GET') {
                fail(405, 'Method not allowed.');
            }
            respond(200, ['data' => $repo->tabsWithSlides()]);
            break;

        case 'tabs':
            if ($method !== 'GET') {
                fail(405, 'Method not allowed.');
            }
            respond(200, ['data' => $repo->allTabs()]);
            break;

        case 'slides':
            switch ($method) {
                case 'GET':
                    if ($id !== null) {
                        $slide = $repo->findSlide($id);
                        $slide === null
                            ? fail(404, 'Slide not found.')
                            : respond(200, ['data' => $slide]);
                    }
                    // Paginated list. Defaults to page 1, 10 per page;
                    // per_page is capped to protect the server.
                    $page    = max(1, (int) ($_GET['page'] ?? 1));
                    $perPage = (int) ($_GET['per_page'] ?? 10);
                    $perPage = min(max($perPage, 1), 100);

                    $total      = $repo->countSlides();
                    $totalPages = (int) max(1, ceil($total / $perPage));
                    $page       = min($page, $totalPages);
                    $offset     = ($page - 1) * $perPage;

                    respond(200, [
                        'data' => $repo->pageOfSlides($perPage, $offset),
                        'meta' => [
                            'page'        => $page,
                            'per_page'    => $perPage,
                            'total'       => $total,
                            'total_pages' => $totalPages,
                            'offset'      => $offset,
                        ],
                    ]);
                    break;

                case 'POST':
                    [$clean, $errors] = validateSlide(requestBody(), $repo);
                    if ($errors !== []) {
                        fail(422, 'Validation failed.', $errors);
                    }
                    $newId = $repo->createSlide($clean);
                    respond(201, ['data' => $repo->findSlide($newId)]);
                    break;

                case 'PUT':
                case 'PATCH':
                    if ($id === null) {
                        fail(400, 'Slide id is required.');
                    }
                    if ($repo->findSlide($id) === null) {
                        fail(404, 'Slide not found.');
                    }
                    [$clean, $errors] = validateSlide(requestBody(), $repo);
                    if ($errors !== []) {
                        fail(422, 'Validation failed.', $errors);
                    }
                    $repo->updateSlide($id, $clean);
                    respond(200, ['data' => $repo->findSlide($id)]);
                    break;

                case 'DELETE':
                    if ($id === null) {
                        fail(400, 'Slide id is required.');
                    }
                    $repo->deleteSlide($id)
                        ? respond(200, ['data' => ['id' => $id, 'deleted' => true]])
                        : fail(404, 'Slide not found.');
                    break;

                default:
                    fail(405, 'Method not allowed.');
            }
            break;

        default:
            fail(404, 'Unknown resource.');
    }
} catch (Throwable $e) {
    $message = $config['debug']
        ? $e->getMessage()
        : 'An unexpected server error occurred.';
    fail(500, $message);
}
