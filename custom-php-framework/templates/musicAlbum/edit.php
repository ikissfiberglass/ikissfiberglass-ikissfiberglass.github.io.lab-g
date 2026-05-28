<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edit album</title>
    <link rel="stylesheet" href="/assets/dist/style.min.css">

</head>
<body>
<div class="container">
<nav>
    <a href="?action=post-index">Posts</a> |
    <a href="?action=album-index">Albums</a>
</nav>

<h1>Edit album</h1>

<form action="?action=album-edit&id=<?php echo $album->getId(); ?>" method="post">
    <p>
        <label>Title:
            <input type="text" name="album[title]"
                   value="<?php echo htmlspecialchars($album->getTitle()); ?>" required>
        </label>
    </p>

    <p>
        <label>Artist:
            <input type="text" name="album[artist]"
                   value="<?php echo htmlspecialchars($album->getArtist()); ?>" required>
        </label>
    </p>

    <p>
        <label>Year:
            <input type="number" name="album[year]"
                   value="<?php echo htmlspecialchars($album->getYear()); ?>" required>
        </label>
    </p>

    <p>
        <button type="submit">Save changes</button>
    </p>
</form>

<p><a href="?action=album-index">Back to albums</a></p>
</div>
</body>
</html>
