<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Create album</title>

    <link rel="stylesheet" href="/assets/dist/style.min.css">

</head>
<body>
<div class="container">
<nav>
    <a href="?action=post-index">Posts</a> |
    <a href="?action=album-index">Albums</a>
</nav>

<h1>Create new album</h1>

<form action="?action=album-create" method="post">
    <p>
        <label>Title:
            <input type="text" name="title" required>
        </label>
    </p>

    <p>
        <label>Artist:
            <input type="text" name="artist" required>
        </label>
    </p>

    <p>
        <label>Year:
            <input type="number" name="year" required>
        </label>
    </p>

    <p>
        <button type="submit">Save</button>
    </p>
</form>

<p><a href="?action=album-index">Back to albums</a></p>
</div>
</body>
</html>
