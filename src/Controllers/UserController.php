<?php

namespace Controllers;

use Config\Database;
use PDO;

class UserController
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->connect();
    }

    // GET /users
    public function index()
    {
        $stmt = $this->db->query("SELECT * FROM users");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // GET /users/{id}
    public function show($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    }

    // POST /users
    public function store()
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $this->db->prepare(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
        );

        $stmt->execute([
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT)
        ]);

        echo json_encode(["message" => "User created successfully"]);
    }

    // PUT /users/{id}
    public function update($id)
    {
        $data = json_decode(file_get_contents('php://input'), true);

        $stmt = $this->db->prepare(
            "UPDATE users SET username=?, email=?, password=? WHERE id=?"
        );

        $stmt->execute([
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_BCRYPT),
            $id
        ]);

        echo json_encode(["message" => "User updated successfully"]);
    }

    // DELETE /users/{id}
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode(["message" => "User deleted"]);
    }
}