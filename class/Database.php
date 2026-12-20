
<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $nama, $email);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    // Mencari akun berdasarkan email.
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    // Menyimpan akun baru.
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";

        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);

        return $stmt->execute();
    }

    // Mengambil semua artikel dari database.
    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan artikel baru ke database.
    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);

        return $stmt->execute();
    }

    // Mengubah artikel berdasarkan ID.
    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $judul, $isi, $id);

        return $stmt->execute();
    }

    // Menghapus artikel berdasarkan ID.
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>

            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    public function getAllUsers()
    {
        $result = $this->conn->query(
            "SELECT id, nama, email FROM users"
        );
<<<<<<< HEAD
=======

>>>>>>> origin/main
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
<<<<<<< HEAD
        $stmt->bind_param("ss", $nama, $email);
=======

        $stmt->bind_param("ss", $nama, $email);

>>>>>>> origin/main
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM users WHERE id = ?"
        );
<<<<<<< HEAD
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Mencari akun berdasarkan email.
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    // Menyimpan akun baru.
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // Mengambil semua artikel dari database.
    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan artikel baru ke database.
    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        $stmt->bind_param("ss", $judul, $isi);

        return $stmt->execute();
    }

    // Mengubah artikel berdasarkan ID.
    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        $stmt->bind_param("ssi", $judul, $isi, $id);

        return $stmt->execute();
    }

    // Menghapus artikel berdasarkan ID.
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );
=======
>>>>>>> origin/main

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>
