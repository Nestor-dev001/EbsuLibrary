<?php

$book = null;

if (isset($_GET['id'])) {
    $bookId = htmlspecialchars($_GET['id']);
    $apiUrl = "https://www.googleapis.com/books/v1/volumes/" . urlencode($bookId);

    $response = @file_get_contents($apiUrl);
    if ($response) {
        $data = json_decode($response, true);
        if (!empty($data['volumeInfo'])) {
            $info = $data['volumeInfo'];
            $books[] = [
                'title' => $info['title'] ?? 'No Title',
                'authors' => isset($info['authors']) ? implode(', ', $info['authors']) : 'Unknown Author',
                'thumbnail' => $info['imageLinks']['thumbnail'] ?? '',
                'link' => "https://books.google.com/books?id=" . urlencode($bookId),
                'publishedDate' => $info['publishedDate'] ?? '',
                'description' => $info['description'] ?? 'No description'
            ];
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?= $book ? $book['title'] : 'Book Details' ?></title>
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            height: 100%;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        body {
            font-family: 'Poppins', sans-serif;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background: #f8f9fa;
            height: 100vh;
            overflow: hidden;
        }

        .generalContainer {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            overflow-y: auto;
        }

        .material-card {
            text-align: left !important;
            background: #fff;
            border-radius: 10px;
            padding: 2rem;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            height: 100vh;
            overflow-y: auto;
        }

        .material-card img {
            width: 200px;
            height: auto;
            margin-bottom: 1rem;
        }

        .book-detail h2 {
            margin-bottom: 0.5rem;
        }

        .book-detail p {
            color: #555;
        }

        .material-card a {
            display: inline-block;
            margin-top: 1rem;
            background: #11c888;
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .material-card a:hover {
            background: #47dba7ff;
        }

        .material-card .book-info p .description {
            font-size: 14px !important;
        }

        .backBtn i {
            font-size: 20px;
            color: #11c888;
        }

        .backBtn a {
            font-size: 20px;
            background: transparent;
            display: flex;
            align-items: left;
            justify-content: left;
            text-align: left;
            width: 0;
        }

        .backBtn a:hover {
            background: transparent;
        }

        .backBtn a i {
            font-size: 20px;
            color: #11c888;
        }


        @media(max-width: 1200px) {
            body {
                font-family: 'Poppins', sans-serif;
                height: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                background: #f8f9fa;
                height: 100vh;
                overflow: hidden;
            }

            .material-card img {
                width: 300px;
                height: auto;
                margin-bottom: 1rem;
            }

            .material-card .cardmaterial {
                display: flex;
                flex-direction: column;
                justify-content: center;
                height: 100vh;
                width: 100%;
                padding: 0 10px;
            }

            .material-card {
                text-align: left !important;
                background: #fff;
                border-radius: 10px;
                padding: 2rem;
                max-width: none;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
                text-align: center;
                width: 100%;
            }

            .material-card .book-info p .description,
            p,
            b {
                font-size: 25px !important;
            }

            .material-card a {
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                padding: 0.7rem 1.5rem;
                height: 100px;
                font-size: 30px;

            }

            .backBtn a {
                font-size: 50px;
                background: transparent;
                display: flex;
                align-items: left;
                justify-content: left;
                text-align: left;
                width: 0;
            }

            .backBtn a:hover {
                background: transparent;

            }

            .backBtn a i {
                font-size: 50px;
                color: #11c888;
            }
        }
    </style>
</head>

<body>

    <div class="generalContainer">

        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>

                <div class="material-card">
                    <div class="backBtn">
                        <a href="./studentdashboard.php"><i class='bx  bx-arrow-left-circle'></i></a>
                    </div>
                    <div class="cardmaterial">
                        <div class="img">
                            <?php if (!empty($book['thumbnail'])): ?>
                                <img src="<?= $book['thumbnail'] ?>" alt="Book cover">
                            <?php endif; ?>
                        </div>


                        <div class="book-info">
                            <h4><?= $book['title'] ?></h4>
                            <p><b>By:</b> <?= $book['authors'] ?></p>
                            <p><b>publishedDate:</b> <?= $book['publishedDate'] ?></p>
                            <p><b>Description:</b> <small class="description"><?= $book['description'] ?></small> </p>
                            <a href="<?= $book['link'] ?>" target="_blank" class="view-btn">View Book</a>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php elseif (!empty($searchTerm)): ?>
            <p>No results found.</p>
        <?php endif; ?>
    </div>
</body>

</html>