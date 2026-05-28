<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($album->getTitle()); ?></title>

    <link rel="stylesheet" href="/assets/dist/style.min.css">
</head>
<body>
<div class="container">

<nav>
    <a href="?action=post-index">Posts</a> |
    <a href="?action=album-index">Albums</a>
</nav>

<h1><?php echo htmlspecialchars($album->getTitle()); ?></h1>

<p><strong>Artist:</strong> <?php echo htmlspecialchars($album->getArtist()); ?></p>
<p><strong>Year:</strong> <?php echo htmlspecialchars($album->getYear()); ?></p>

<p>
    <a href="?action=album-edit&id=<?php echo $album->getId(); ?>">Edit</a>
</p>

<p>
    <a href="?action=album-index">Back to albums</a>
</p>

</div>
</body>
</html>
