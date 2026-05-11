<?php

namespace App\Models;

use App\Core\{QueryBuilder};
// use App\Core\Request;

// use \PDO;

class Brand extends QueryBuilder
{
    // protected $pdo;
    protected $tableName = 'brands';

    public function __construct() {    
        parent::__construct();
    }    

    // public function all()
    // {
    //     $sql = "SELECT * from {$this->tableName}";
    //     $statement = $this->pdo->prepare($sql);
    //     $statement->execute();
    //     return $statement->fetchAll(PDO::FETCH_ASSOC);
    // }

    // public function find($id)
    // {   
    //     $brands = $this->all();
    //     foreach ($brands as $brand) {
    //         if ($brand['id'] == $id) {
    //             return $brand;
    //         }
    //     }
    //     return null;
    // }

    // public function find($id)
    // {   
    //     $sql = "SELECT * from {$this->tableName} WHERE id = ?";
    //     $statement = $this->pdo->prepare($sql);
    //     $statement->execute([$id]);
    //     return $statement->fetch(PDO::FETCH_ASSOC);

    //     // $brands = $this->all();
    //     // foreach ($brands as $brand) {
    //     //     if ($brand['id'] == $id) {
    //     //         return $brand;
    //     //     }
    //     // }
    //     // return null;
    // }

    

    // public function create()
    // {
    //     $request = Request::createFromGlobals();
    //     $name = $request->input('name', '');
    //     $description = $request->input('description', '');
    //     $sql = "INSERT INTO $this->tableName (name, description) VALUES (?, ?)";
    //     $stmt = $this->pdo->prepare($sql);
    //     return $stmt->execute([$name, $description]);
    // }

    // public function update()
    // {
    //     $request = Request::createFromGlobals();
    //     $id = $request->input('id');
    //     $name = $request->input('name', '');
    //     $description = $request->input('description', '');
    //     $sql = "UPDATE {$this->tableName} SET name = ?, description = ? WHERE id = ?";
    //     $stmt = $this->pdo->prepare($sql);
    //     return $stmt->execute([$name, $description, $id]);
        
    //     // return ['id' => $id, 'name' => $data['name']];
    // }

    // public function delete($id)
    // {
    //     $sql = "DELETE FROM {$this->tableName} WHERE id = ?";
    //     $stmt = $this->pdo->prepare($sql);
    //     return $stmt->execute([$id]);
    // }

}