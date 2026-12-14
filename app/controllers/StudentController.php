<?php

require_once '../app/core/Controller.php';
require_once '../app/core/Auth.php';
require_once '../app/models/Student.php';

class StudentController extends Controller
{
    public function home()
    {
        echo "Accueil Thoth";
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
            $password = $_POST['password'] ?? null;
            $student = filter_var($email, FILTER_VALIDATE_EMAIL)
                ? (new Student())->findByEmail($email)
                : null;

            if (!$student || !is_string($password) || !password_verify($password, $student['password'])) {
                http_response_code(401);
                echo 'Email ou mot de passe incorrect';
            } else {
                session_regenerate_id(true);
                Auth::login($student['id']);
                header('Location: ' . BASE_PATH . '/student/dashboard');
                exit;
            }
        }

        $this->view('student/login');
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!is_string($_POST['name'] ?? null) || !is_string($_POST['email'] ?? null)
                || !is_string($_POST['password'] ?? null)) {
                http_response_code(422);
                echo 'Tous les champs sont obligatoires';
                return;
            }

            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validation simple
            if ($name === '' || $email === '' || $password === '') {
                echo "Tous les champs sont obligatoires";
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "Email invalide";
                return;
            }

            $studentModel = new Student();

            if ($studentModel->findByEmail($email)) {
                echo "Email déjà utilisé";
                return;
            }

            // Hash du mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $studentModel->create($name, $email, $hashedPassword);

            // Redirection vers login
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $this->view('student/register');
    }

    public function dashboard()
    {
        if (!Auth::check()) {
            header('Location: ' . BASE_PATH . '/login');
            exit;
        }

        $this->view('student/dashboard');
    }

    public function logout()
    {
        Auth::logout();
        header('Location: ' . BASE_PATH . '/login');
        exit;
    }
}
