<?php
include_once __DIR__ . '/../config/database.php';

class Transaction {
    private $conn;
    private $table_name = "transactions";

    public $id;
    public $customer_id;
    public $product_id;
    public $quantity;
    public $total_price;
    public $transaction_date;
    public $status;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    // CREATE
    public function create() {
        $query = "INSERT INTO {$this->table_name} 
                  (customer_id, product_id, quantity, total_price, status)
                  VALUES (:customer_id, :product_id, :quantity, :total_price, :status)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":customer_id", $this->customer_id);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":quantity", $this->quantity);
        $stmt->bindParam(":total_price", $this->total_price);
        $stmt->bindParam(":status", $this->status);

        return $stmt->execute();
    }

    // READ ALL (JOIN)
    public function readAll() {
        $query = "SELECT 
                    t.id,
                    c.name AS customer_name,
                    p.name AS product_name,
                    t.quantity,
                    t.total_price,
                    t.transaction_date,
                    t.status
                  FROM {$this->table_name} t
                  JOIN customers c ON t.customer_id = c.id
                  JOIN products p ON t.product_id = p.id
                  ORDER BY t.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ ONE
    public function readOne() {
        $query = "SELECT * FROM {$this->table_name} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->customer_id = $row['customer_id'];
            $this->product_id = $row['product_id'];
            $this->quantity = $row['quantity'];
            $this->total_price = $row['total_price'];
            $this->transaction_date = $row['transaction_date'];
            $this->status = $row['status'];
        }
    }

    // UPDATE STATUS
    public function updateStatus() {
        $query = "UPDATE {$this->table_name} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":status", $this->status);
        return $stmt->execute();
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM {$this->table_name} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>
