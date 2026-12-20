
<?php

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = new Database();

    // GET: Mengambil seluruh artikel.
    if ($method === 'GET') {
        $data = $db->getAllArticles();

        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
    }

    // POST: Menambahkan artikel.
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);

        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi.'
            ]);
        } else {
            $berhasil = $db->insertArticle($judul, $isi);

            if ($berhasil) {
                http_response_code(201);
                echo json_encode([
                    'success' => true,
                    'message' => 'Artikel berhasil ditambahkan.'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menambahkan artikel.'
                ]);
            }
        }
    }

    // PUT: Mengubah artikel.
    elseif ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);

        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if (!$id || $id < 1 || $judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID, judul, dan isi wajib diisi dengan benar.'
            ]);
        } else {
            $berhasil = $db->updateArticle($id, $judul, $isi);

            if ($berhasil) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Artikel berhasil diperbarui.'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal memperbarui artikel.'
                ]);
            }
        }
    }

    // DELETE: Menghapus artikel.
    elseif ($method === 'DELETE') {
        $input = json_decode(file_get_contents('php://input'), true);

        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID artikel tidak valid.'
            ]);
        } else {
            $berhasil = $db->deleteArticle($id);

            if ($berhasil) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Artikel berhasil dihapus.'
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menghapus artikel.'
                ]);
            }
        }
    }

    // Method tidak dikenal.
    else {
        http_response_code(405);

        echo json_encode([
            'success' => false,
            'message' => 'Method tidak diizinkan.'
        ]);
    }

    $db->close();

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server.'
    ]);
}
