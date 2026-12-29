
<h1 class="text-3xl font-bold">Les tâches</h1>

<div class="my-6 grid grid-cols-3 gap-3">
  <?php foreach (ETATS as $nom): ?>
    <p class="rounded-xl bg-teal-50 p-4"><strong class="block text-4xl"><?= $resume[$nom] ?? 0 ?></strong><?= e($nom) ?></p>
  <?php endforeach; ?>
</div>

<!-- La recherche arrive ici -->

<table class="w-full text-left">
  <tr class="border-b-2 border-stone-900">
    <th class="py-3">Titre</th><th>Date limite</th><th>État</th><th>Projet</th><th></th>
  </tr>
  <tr class="border-b border-stone-200">
    <td class="py-3 font-semibold">Un exemple</td>
    <td>2027-01-01</td>
    <td>à faire</td>
    <td>Mon projet</td>
    <td class="text-right"><!-- Les actions arrivent ici --></td>
  </tr>
</table>
<p class="mt-4 text-stone-600"><?= count($tache ?? []) ?> ligne(s)</p>

