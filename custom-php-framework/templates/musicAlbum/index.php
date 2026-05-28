<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Music albums</title>
    <link rel="stylesheet" href="/assets/dist/style.min.css">

</head>
<body>
<div class="container">
<nav>
    <a href="?action=post-index">Posts</a> |
    <a href="?action=album-index">Albums</a>
</nav>

<h1>Music albums</h1>

<a href="?action=album-create">Create new album</a>


<?php if (empty($albums)): ?>
    <p>No albums yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($albums as $album): ?>
            <li>
                <a href="?action=album-show&id=<?php echo $album->getId(); ?>">
                    <?php echo htmlspecialchars($album->getTitle()); ?>
                    (<?php echo htmlspecialchars($album->getArtist()); ?>,
                    <?php echo htmlspecialchars($album->getYear()); ?>)
                </a>
                |
                <a href="?action=album-edit&id=<?php echo $album->getId(); ?>">Edit</a>
                |
                <a href="?action=album-delete&id=<?php echo $album->getId(); ?>"
                   onclick="return confirm('Delete this album?');">Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
</div>
</body>
</html>
