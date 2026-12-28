<?php
function taches(){
  {
    $tache = lire(
        'SELECT c.id, c.titre, c.date_limite, c.etat, p.nom AS projet
         FROM tache c
         JOIN projet p ON p.id = c.projet_id
         ORDER BY c.id'
    );

    return $tache;
}

}

?>