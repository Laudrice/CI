<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'email'];

    protected $useTimestamps = true;

    // Validation
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Le nom est requis',
            'min_length' => 'Le nom doit contenir au moins 2 caractères',
        ],
        'email' => [
            'required' => 'L\'email est requis',
            'valid_email' => 'L\'email est invalide',
            'is_unique' => 'Cet email est déjà utilisé',
        ],
    ];

    // 🔹 SRP : logique métier liée à User uniquement

    public function getAllUsers()
    {
        return $this->findAll();
    }

    public function getUser($id)
    {
        return $this->find($id);
    }

    public function createUser(array $data)
    {
        if (!$this->validate($data)) {
            throw new \Exception($this->validator->listErrors());
        }

        return $this->insert($data);
    }

    public function updateUser($id, array $data)
    {
        // Ajouter l'ID pour la validation (is_unique)
        $this->getValidationRules(['id' => $id]);
        
        if (!$this->validate($data)) {
            throw new \Exception($this->validator->listErrors());
        }

        return $this->update($id, $data);
    }

    public function deleteUser($id)
    {
        return $this->delete($id);
    }
}