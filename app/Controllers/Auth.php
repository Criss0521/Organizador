<?php

namespace App\Controllers;

use App\Models\JardinModel;
use App\Models\UsuarioModel;

class Auth extends BaseController
{
    // Muestra la pantalla de login/registro
        // Página de inicio de sesión
    public function index()
    {
        if (session()->get('usuario_id')) {
            return redirect()->to('/');
        }
        return view('login');
    }

    // Página de crear cuenta
    public function formRegistro()
    {
        if (session()->get('usuario_id')) {
            return redirect()->to('/');
        }
        return view('registro');
    }

    public function registro()
    {
        $reglas = [
            'nombre'   => 'required|min_length[2]|max_length[60]',
            'email'    => 'required|valid_email|max_length[120]|is_unique[usuarios.email]',
            'password' => 'required|min_length[6]',
        ];
        $mensajes = [
            'nombre'   => ['required' => 'El nombre es obligatorio.'],
            'email'    => [
                'required'    => 'El email es obligatorio.',
                'valid_email' => 'El email no es válido.',
                'is_unique'   => 'Ya existe una cuenta con ese email.',
            ],
            'password' => [
                'required'   => 'La contraseña es obligatoria.',
                'min_length' => 'La contraseña debe tener al menos 6 caracteres.',
            ],
        ];

        if (! $this->validate($reglas, $mensajes)) {
            return $this->response->setStatusCode(422)
                                  ->setJSON(['errores' => $this->validator->getErrors()]);
        }

        $nombre = trim($this->request->getPost('nombre'));
        $email  = trim($this->request->getPost('email'));

        $id = (new UsuarioModel())->insert([
            'nombre'        => $nombre,
            'email'         => $email,
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ], true); // true = devolver el id nuevo

        // Cada usuario nuevo arranca con su planta en 0 de agua
        (new JardinModel())->insert(['usuario_id' => $id, 'agua' => 0]);

        $this->abrirSesion($id, $nombre);

        return $this->response->setJSON(['ok' => true]);
    }

    public function login()
    {
        $email = trim((string) $this->request->getPost('email'));
        $pass  = (string) $this->request->getPost('password');

        $usuario = (new UsuarioModel())->where('email', $email)->first();

        if (! $usuario || ! password_verify($pass, $usuario['password_hash'])) {
            return $this->response->setStatusCode(401)
                                  ->setJSON(['mensaje' => 'Email o contraseña incorrectos.']);
        }

        $this->abrirSesion((int) $usuario['id'], $usuario['nombre']);

        return $this->response->setJSON(['ok' => true]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    private function abrirSesion(int $id, string $nombre): void
    {
        session()->regenerate(); // nuevo id de sesión al loguearse
        session()->set(['usuario_id' => $id, 'nombre' => $nombre]);
    }
}
