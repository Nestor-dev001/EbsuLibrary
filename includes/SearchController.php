 <?php
    $books = [];
    $searchTerm = '';

    if (isset($_GET['search'])) {
        $searchTerm = htmlspecialchars($_GET['search']);
        $apiUrl = "https://www.googleapis.com/books/v1/volumes?q=" . urlencode($searchTerm) . "&maxResults=20";

        $response = @file_get_contents($apiUrl);
        if ($response) {
            $data = json_decode($response, true);
            if (!empty($data['items'])) {
                foreach ($data['items'] as $item) {
                    $info = $item['volumeInfo'];
                    $books[] = [
                        'id' => $item['id'] ?? 'no id found',
                        'title' => $info['title'] ?? 'No Title',
                        'authors' => isset($info['authors']) ? implode(', ', $info['authors']) : 'Unknown Author',
                        'thumbnail' => $info['imageLinks']['thumbnail'] ?? '',
                        'link' => $info['infoLink'] ?? '#',
                        'description' => $info['description'] ?? ''
                    ];
                }
            }
        }
    }
