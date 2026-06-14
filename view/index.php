<?php 
    include 'includes/SearchController.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Search</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Search for a Book</h2>

    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search for a book" required>
        <input type="submit" value="Search">
    </form>

    <div id="results">
        <?php if (!empty($searchTerm)): ?>
            <h3>Search Results for '<em><?= $searchTerm ?></em>'</h3>
        <?php endif; ?>

        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>
                <div class="book">
                    <?php if (!empty($book['thumbnail'])): ?>
                        <img src="<?= $book['thumbnail'] ?>" alt="Book cover">
                    <?php endif; ?>

                    <div class="book-info">
                        <strong><?= $book['title'] ?></strong><br>
                        By: <?= $book['authors'] ?><br>
                        <a href="<?= $book['link'] ?>" target="_blank">View Book</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php elseif (!empty($searchTerm)): ?>
            <p>No results found.</p>
        <?php endif; ?>
    </div>

</body>
</html>
