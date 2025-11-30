<?php
namespace Models;

abstract class User {
    protected $id;
    protected $nama;
    protected $email;
    protected $password;
    protected $role;

    public function __construct($id = null, $nama = '', $email = '', $password = '', $role = '') {
        $this->id = $id;
        $this->nama = $nama;
        $this->email = $email;
        $this->password = $password;
        $this->role = $role;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getEmail() { return $this->email; }
    public function getRole() { return $this->role; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setNama($nama) { $this->nama = $nama; }
    public function setEmail($email) { $this->email = $email; }
    public function setPassword($password) { $this->password = password_hash($password, PASSWORD_DEFAULT); }

    abstract public function hasAccess($feature);

    public function login($inputPassword) {
        return password_verify($inputPassword, $this->password);
    }
}
