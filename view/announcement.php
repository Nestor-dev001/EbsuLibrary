<?php
include '../includes/studentCheck.php';
include './includes/head_structure.php';
$messages = $dbconnection->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<style>
    :root {
        --primary-color: #11c888;
        --delete-color: #dc3545;
        --card-bg: #ffffff;
        --card-border: #e6e6e6;
        --text-color: #525050ff;
        --muted-text: #6c757d;
    }

    .message-section {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .message-container {
        background-color: var(--card-bg);
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        width: 400px;
        padding: 30px;
    }

    button {
        background-color: var(--primary-color);
        color: white;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        padding: 12px;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
    }

    button:hover {
        background-color: #29d397;
    }

    .messageDisplay {
        flex: 1;
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        padding: 20px;
        max-height: 500px;
        overflow-y: auto;
    }


    .messageDisplay::-webkit-scrollbar {
        width: 5px;
    }

    .messageDisplay::-webkit-scrollbar-thumb {
        background: #aeafafff;
        border-radius: 20px;
    }

    .messageCard {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-left: 3px solid var(--primary-color);
        padding: 15px;
        margin-bottom: 15px;
    }

    .messageCard h3 {
        margin-bottom: 8px;
        color: #1e1b27ff;
        font-size: 15px;
    }

    .messageCard p {
        font-size: 13px;
        color: var(--text-color);
    }

    @media(max-width: 1200px) {
        .message-section {
            flex-direction: column;
            justify-content: center;
            width: 100%;
            overflow-y: auto;
        }

        .message-section .messageDisplay {
            overflow: auto;
            padding: 10px;

        }

        .message-section .message-container {
            width: 100%;
        }
    }

    @media(max-width: 600px) {
        .message-section .message-container {
            width: 100%;
        }
    }
</style>

<body>
    <div class="dashboard-wrapper">
        <?php include './includes/sidebar.php' ?>
        <main class="main" id="main" tabindex="-1">
            <?php include './includes/topnav.php'; ?>
            <div class="message-section">
                <div class="messageDisplay">
                    <?php if (empty($messages)): ?>
                        <p>No messages yet.</p>
                    <?php else: ?>
                        <?php foreach ($messages as $msg): ?>
                            <div class="messageCard">
                                <h3><?= htmlspecialchars($msg['messageHeader']) ?></h3>
                                <p>
                                    <?= nl2br(htmlspecialchars($msg['messageContent'])) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>