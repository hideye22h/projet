<?php

class GestionnaireController extends BaseController
{
    public function dashboard(): void
    {
        $reclamModel = new Reclamation();

        // Stats existantes
        $catStats = $reclamModel->stats(); // <-- ça donne le vrai total et stats

        $timeSeries = $reclamModel->timeSeries(3650); // 10 ans
        $statusDist = $reclamModel->statusDistribution();

        // Liste complète des réclamations avec catégorie
        $reclamations = $reclamModel->allWithCategorie(); 

        // Statistiques pour les graphiques via méthodes publiques
        $statusData = $reclamModel->getStatusDistribution();
        $categoryData = $reclamModel->getCategoryDistribution();

        // Envoi vers la vue
        $this->render('dashboard/gestionnaire', compact(
            'catStats', 
            'timeSeries', 
            'statusDist', 
            'reclamations', 
            'statusData', 
            'categoryData'
        ));
    }

    public function reclamations(): void
    {
        $statut = $_GET['statut'] ?? null;
        $categorieId = isset($_GET['categorie_id']) ? (int)$_GET['categorie_id'] : null;
        $dateMin = $_GET['date_min'] ?? null;
        $dateMax = $_GET['date_max'] ?? null;
        $isSeen = isset($_GET['is_seen']) ? (int)$_GET['is_seen'] : null;
        $priorite = $_GET['priorite'] ?? null;

        $reclamModel = new Reclamation();
        $catModel = new Categorie();

        $categories = $catModel->all();
        $reclamations = $reclamModel->allFiltered($statut, $categorieId, $dateMin, $dateMax, $isSeen, $priorite);

        // Si on consulte les notifications (is_seen=0) d'un statut particulier, on les marque comme vues
        // mais SEULEMENT après avoir récupéré la liste (pour que l'utilisateur voit ce qu'il vient de cliquer)
        // OU on peut considérer que dès qu'on arrive sur la page, c'est "vu".
        if ($isSeen === 0 && $statut) {
            $reclamModel->markSeenByStatut($statut);
        }

        // Statistiques pour les graphiques
        $statusData = $reclamModel->getStatusDistribution();
        $categoryData = $reclamModel->getCategoryDistribution();

        // Envoi vers la vue
        $this->render('dashboard/reclamations', compact(
            'reclamations', 
            'categories', 
            'statut', 
            'categorieId', 
            'dateMin', 
            'dateMax',
            'priorite',
            'statusData', 
            'categoryData'
        ));
    }

    public function discussions(): void
    {
        $reclamModel = new Reclamation();
        // Pour un gestionnaire, on veut peut-être la dernière réclamation TOUTE confondue ?
        // ou celle qui a une activité récente. 
        // Par défaut: la dernière soumise (plus simple).
        // On utilise allWithCategorie qui trie par date DESC.
        $reclamations = $reclamModel->allWithCategorie();

        if (!empty($reclamations)) {
            // Redirect to the latest reclamation's detail
            $latestId = $reclamations[0]['id'];
            redirect('index.php?page=reclamation_detail&id=' . $latestId);
        } else {
            // Pas de réclamations, on redirige vers la liste
            redirect('index.php?page=reclamations');
        }
    }
}
