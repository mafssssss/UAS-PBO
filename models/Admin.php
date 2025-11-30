<?php
namespace Models;

class Admin extends User {
    public function __construct($id = null, $nama = '', $email = '', $password = '') {
        parent::__construct($id, $nama, $email, $password, 'admin');
    }

    public function hasAccess($feature) {
        // Admin memiliki akses penuh
        return true;
    }

    public function kelolaUser() {
        return "Admin dapat mengelola semua user";
    }

    public function kelolaMasterData() {
        return "Admin dapat mengelola master data";
    }
}
