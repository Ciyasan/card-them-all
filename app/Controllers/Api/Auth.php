<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class Auth extends ResourceController
{
    // public function login()
    // {
    //     $rules = [
    //         'email' => 'required|valid_email',
    //         'password' => 'required',
    //     ];
    //     if (!$this->validate($rules)) {
    //         return $this->failValidationErrors($this->validator->getErrors());
    //     }
    //     $userModel = model('UserModel');
    //     $user = $userModel->where('email', $this->request->getPost('email'))->first();
    //     if (!$user) {
    //         return $this->failUnauthorized("Identifiants incorrects");
    //     }
    //     return $this->respond($user);
    // }
    public function token()
    {
        try {
            $id = $this->request->getVar('user_id');
            $user = model('UserModel')->find($id);
            if (!$user) {
                return $this->failNotFound("Utilisateur introuvable");
            }
            helper('api_tokens');
            $token = generate_api_token();
            $data = [
                'user_id' => $id,
                'token' => $token,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $atm = model('ApiTokensModel');
            if ($tok = $atm->where('user_id', $id)->first()) {
                $data['id'] = $tok['id'];
            }
            $atm->save($data);
            return $this->respond(
                ["token" => $token]
            );
        } catch (\Exception $e) {
            return $this->fail(
                $e->getMessage(),
                ResponseInterface::HTTP_INTERNAL_SERVER_ERROR
            );
        }
    }

    public function validateToken()
    {
        return $this->respond(["message" => "Coucou"]);
    }
}
