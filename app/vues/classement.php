<?php // Variables reçues : $equipes (déjà triées, avec 'points' et 'joues') ?>
<h1>Classement</h1>
<table>
    <thead>
        <tr>
            <th scope="col">Rang</th>
            <th scope="col">Équipe</th>
            <th scope="col">Matchs joués</th>
            <th scope="col">Points</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($equipes as $i => $equipe): ?>
            <tr class="<?= $i === 0 ? 'leader' : '' ?>">
                <td><?= e($i + 1) ?></td>
                <td><a href="<?= e('/equipes/' . $equipe['id']) ?>"><?= e($equipe['nom']) ?></a></td>
                <td><?= e($equipe['joues']) ?></td>
                <td><?= e($equipe['points']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
