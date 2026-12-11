<?php
// controllers/LivreController.php
require_once __DIR__ . '/../models/Livre.php';

class LivreController
{
    private Livre $modele;

    public function __construct()
    {
        $this->modele = new Livre();
    }

    /** GET index.php?action=liste */
    public function liste(): void
    {
        $livres = $this->modele->getAll();   // 1. demander les données
        $this->render('livres/liste', [      // 2. choisir la vue
            'titrePage' => 'Catalogue',
            'livres'    => $livres,
        ]);
    }

    /** GET index.php?action=formulaire */
    public function formulaire(): void
    {
        $this->render('livres/formulaire', [
            'titrePage' => 'Ajouter un livre',
            'erreurs'   => [],
            'old'       => ['titre' => '', 'auteur' => '', 'annee' => ''],
        ]);
    }

    /** POST index.php?action=enregistrer */
    public function enregistrer(): void
    {
        $titre  = trim($_POST['titre'] ?? '');
        $auteur = trim($_POST['auteur'] ?? '');
        $annee  = trim($_POST['annee'] ?? '');

        // Validation des entrées
        $erreurs = [];
        if ($titre === '')  { $erreurs[] = 'Le titre est obligatoire.'; }
        if ($auteur === '') { $erreurs[] = "L'auteur est obligatoire."; }
        if ($annee !== '' && !ctype_digit($annee)) {
            $erreurs[] = "L'année doit être un nombre.";
        }

        if ($erreurs) { // on réaffiche le formulaire
            $this->render('livres/formulaire', [
                'titrePage' => 'Ajouter un livre',
                'erreurs'   => $erreurs,
                'old'       => compact('titre', 'auteur', 'annee'),
            ]);
            return;
        }

        $this->modele->create($titre, $auteur, $annee === '' ? null : (int) $annee);
        $this->redirect('liste'); // Post/Redirect/Get
    }

    /** POST index.php?action=supprimer */
    public function supprimer(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->modele->delete($id);
        }
        $this->redirect('liste');
    }

    // ---------- Outils internes ----------

    /** Charge une vue en lui transmettant des variables */
    private function render(string $vue, array $donnees = []): void
    {
        extract($donnees); // ['livres' => [...]] devient la variable $livres
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $vue . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    private function redirect(string $action): void
    {
        header('Location: index.php?action=' . $action);
        exit;
    }
}
