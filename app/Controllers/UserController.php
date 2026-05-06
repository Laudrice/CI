<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    protected $userModel;

    // 🔹 DIP simplifié (injection basique)
    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // GET /users
    public function index()
    {
        return $this->respond($this->userModel->getAllUsers());
    }

    // GET /users/1
    public function show($id = null)
    {
        $user = $this->userModel->getUser($id);

        if (!$user) {
            return $this->failNotFound("User introuvable");
        }

        return $this->respond($user);
    }

    // POST /users
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);

            $this->userModel->createUser($data);

            return $this->respondCreated([
                'message' => 'User créé'
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    // PUT /users/1
    public function update($id = null)
    {
        try {
            if (!$this->userModel->getUser($id)) {
                return $this->failNotFound("User introuvable");
            }

            $data = $this->request->getJSON(true);
            $this->userModel->updateUser($id, $data);

            return $this->respond([
                'message' => 'User modifié',
                'user' => $this->userModel->getUser($id)
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }

    // DELETE /users/1
    public function delete($id = null)
    {
        try {
            if (!$this->userModel->getUser($id)) {
                return $this->failNotFound("User introuvable");
            }

            $this->userModel->deleteUser($id);

            return $this->respondDeleted([
                'message' => 'User supprimé'
            ]);
        } catch (\Exception $e) {
            return $this->fail($e->getMessage());
        }
    }
    public function page()
    {
        return view('users/index');
    }
}