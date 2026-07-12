<?php

namespace App\Controllers;

use App\Repositories\PatientRepository;

class PatientController
{
    private $patientRepository;

    public function __construct()
    {
        $this->patientRepository = new PatientRepository();
    }

    public function index()
    {
        require_login();

        $keyword = trim($_GET['keyword'] ?? '');

        if (!empty($keyword)) {
            $patients = $this->patientRepository->search($keyword);
        } else {
            $patients = $this->patientRepository->getAll();
        }

        require_once __DIR__ . '/../Views/patients/index.php';
    }
}