<?php

class GestionnaireController extends BaseController
{
    public function dashboard(): void
    {
        $statut = $_GET['statut'] ?? null;
        $categorieId = isset($_GET['categorie_id']) ? (int)$_GET['categorie_id'] : null;
        $dateMin = $_GET['date_min'] ?? null;
        $dateMax = $_GET['date_max'] ?? null;

        $reclamModel = new Reclamation();
        $catModel = new Categorie();
        $categories = $catModel->all();
        $reclamations = $reclamModel->allFiltered($statut, $categorieId, $dateMin, $dateMax);

        $this->render('dashboard/gestionnaire', compact('reclamations', 'categories', 'statut', 'categorieId', 'dateMin', 'dateMax'));
    }
}


