<?php
class Supplier {
    private $conn;
    private $table_name = "supplier";

    public $id_supp;
    public $nama;
    public $no_telp;
    public $alamat;
    public $image;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} ORDER BY id_supp DESC");
        $stmt->execute();
        return $stmt;
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table_name} WHERE id_supp = :id LIMIT 1");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create() {
        $stmt = $this->conn->prepare(
            "INSERT INTO {$this->table_name} (nama, no_telp, alamat, image) 
             VALUES (:nama, :no_telp, :alamat, :image)"
        );
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":no_telp", $this->no_telp);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":image", $this->image);
        return $stmt->execute();
    }

    public function update() {
        $query = "UPDATE {$this->table_name} 
                  SET nama=:nama, no_telp=:no_telp, alamat=:alamat, image=:image 
                  WHERE id_supp=:id_supp";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":no_telp", $this->no_telp);
        $stmt->bindParam(":alamat", $this->alamat);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":id_supp", $this->id_supp);
        return $stmt->execute();
    }

    public function delete() {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table_name} WHERE id_supp = ?");
        $stmt->bindParam(1, $this->id_supp, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
