<?php
namespace Interfaces;

interface IRepository {
    public function findById($id);
    public function findAll();
    public function save($data);
    public function delete($id);
}
