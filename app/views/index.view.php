<?php
require_once __DIR__ . '/partial/header.php'; ?>
<div><?php foreach ($users as $user) : ?>

        <li><?php echo "<pre>";
                echo $user->name; ?></li>
    <?php endforeach; ?>
</div>
</div>
<div>
    <h1>Submit your name</h1>
    <form action="/name" method="POST"><input type="text" name="name" placeholder="Enter your name">
        <input type="submit" value="submit">
    </form>
</div>

<?php require_once __DIR__ . '/partial/footer.php'; ?>