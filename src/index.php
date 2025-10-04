<?php

include "./koneksi.php";

header("Content-Type: application/json"); // set header respom json

$method = $_SERVER['REQUEST_METHOD']; // get request method (GET/POST/PUT/DELETE)

switch ($method) {
    case 'GET':
        $result = $koneksi->query("SELECT * FROM berita");
        $row = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        echo json_encode($rows);
        break;
    
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $judul = $koneksi->real_escape_string($data['judul']);
        $konten = $koneksi->real_escape_string($data['konten']);

        $sql = "INSERT INTO berita (judul, konten) VALUES ('$judul', '$konten')";

        if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil dipublikasikan",
                "data" => $data
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Berita gagal di publikasikan",
            ]);
        }
        break;

    case 'PUT':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($id <= 0) {
            echo json_encode([
                "success" => false,
                "message" => "ID berita wajib dikirim di URL (?id=)"
            ]);
            break;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $judul = $koneksi->real_escape_string($data['judul']);
        $konten = $koneksi->real_escape_string($data['konten']);

        $sql = "UPDATE berita SET judul='$judul', konten='$konten' WHERE id=$id";

        if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil diupdate",
                "id" => $id,
                "data" => $data
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Berita gagal diupdate",
                "error"   => $koneksi->error
            ]);
        }
        break;

    case 'DELETE':
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

        if ($id <= 0) {
            echo json_encode([
                "success" => false,
                "message" => "ID berita wajib dikirim di URL (?id=)"
            ]);
            break;
        }

        $sql = "DELETE FROM berita WHERE id=$id";

        if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil dihapus",
                "id" => $id
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Berita gagal dihapus",
                "error"   => $koneksi->error
            ]);
        }
        break;

    default:
        echo json_encode([
            "success" => false,
            "message" => "Metode request tidak dikenali"
        ]);
        break;
}

?>