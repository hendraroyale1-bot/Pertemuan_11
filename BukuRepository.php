<?php

class BukuRepository
{
    public function __construct(private PDO $db)
    {
    }

    // READ (Semua data)
    public function semua(): array
    {
        $stmt = $this->db->query("SELECT * FROM buku ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // READ (Berdasarkan ID)
    public function cariById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM buku WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        return $data ?: null;
    }

    // CREATE
    public function tambah(string $isbn, string $judul, string $penulis, int $tahun): bool
    {
        $sql = "INSERT INTO buku (isbn, judul, penulis, tahun) VALUES (:isbn, :judul, :penulis, :tahun)";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'isbn' => $isbn,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ]);
    }

    // UPDATE
    public function ubah(int $id, string $isbn, string $judul, string $penulis, int $tahun): bool
    {
        $sql = "UPDATE buku SET isbn = :isbn, judul = :judul, penulis = :penulis, tahun = :tahun WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'isbn' => $isbn,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
        ]);
    }

    // DELETE
    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}