<?php foreach ($games as $game): ?>
    <div class="game-card">
        <img src="/uploads/<?= esc($game['image']) ?>" alt="Game Image">
        <h5><?= esc($game['name']) ?></h5>
        <form action="/admin/games/delete/<?= esc($game['id']) ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this game?')">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
<?php endforeach; ?>
