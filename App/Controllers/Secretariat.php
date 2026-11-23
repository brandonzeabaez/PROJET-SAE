<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Departement as DepartementModel;
class Secretariat extends Controller{
    public function __construct(){
        if (($_SESSION['role'] ?? '' ) !== 'departement') {
            $_SESSION['error'] = 'Accès refusé';
            $this->redirect('/connexion');
        }
    }
    public function execute(): void {
        $model = new DepartementModel();
        $infos = $model->findById($_SESSION['departement_id']);
        $this->render('Secretariat/compte', ['title' => 'Mon Compte', 'infos' => $infos]);
    }
}