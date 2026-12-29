<?php
require_once __DIR__ . '/../init.php';

$projets = lire('SELECT id, nom FROM projet ORDER BY id');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $projet = lire_une('SELECT nom FROM projet WHERE id = :id', ['id' => $_POST['projet_id']]);
    echo 'Tu as choisi : ' . e($projet['nom'] ?? 'aucun projet');
}
?>
<form method="post">
  <select name="projet_id">
    <?php foreach ($projets as $i => $projet): ?>
      <option value="<?= $projet['id'] ?>"><?= e($projet['nom']) ?></option>
    <?php endforeach; ?>
  </select>
  <button>Envoyer</button>
</form>