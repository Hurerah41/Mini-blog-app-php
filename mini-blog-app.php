<?php

$post_file = __DIR__ . "/posts.txt";
$comment_file = __DIR__ . "/comments.txt";

// validation 
if(!file_exists($post_file)){
    file_put_contents($post_file, "");
}
if(!file_exists($comment_file)){
    file_put_contents($comment_file, "");
}

// handle new post submission 
if(isset($_POST["submit_post"])){
    $posts = trim($_POST["post_text"]);
    if(!empty($posts)){
        file_put_contents($post_file, $posts);
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }
}

// handle comments
if(isset($_POST["submit_comment"])){
    $comment = trim($_POST["comment_text"]);
    if(!empty($comment)){
        file_put_contents($comment_file, $comment . PHP_EOL , FILE_APPEND);
        header("Location: " . $_SERVER["PHP_SELF"]);
        exit;
    }
}

// fetch post
$postContent = trim(file_get_contents($post_file));

// fetch comments
$comments = file($comment_file , FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini Blog App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 40px 15px;
        }
        .blog-container {
            width: 100%;
            max-width: 600px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            padding: 25px;
            padding-right: 50px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #1877F2;
            font-size: 22px;
        }
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccd0d5;
            background: #f5f6f7;
            resize: none;
            font-size: 14px;
        }
        textarea:focus {
            background: #fff;
            border-color: #1877F2;
            outline: none;
            box-shadow: 0 0 0 2px rgba(24,119,242,0.2);
        }
        button {
            background: #1877F2;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            font-size: 14px;
            margin-bottom: 5px;
        }
        button:hover {
            background: #166fe5;
        }
        .post-card {
            background: #f7f8fa;
            padding: 15px;
            border-radius: 10px;
            margin-top: 25px;
            border: 1px solid #e4e6eb;
        }
        .post-card strong {
            color: #444;
        }
        .no-post {
            text-align: center;
            color: #777;
            margin-top: 20px;
        }
        .comments {
            margin-top: 20px;
        }
        .comment-box {
            background: #f0f2f5;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: 14px;
            border: 1px solid #e4e6eb;
        }
    </style>
</head>
<body>

<div class="blog-container">
    <h1>Mini Blog App</h1>

    <!-- Post Form -->
    <form method="POST">
        <textarea name="post_text" rows="4" placeholder="What's on your mind?"></textarea>
        <button type="submit" name="submit_post">Post</button>
    </form>

    <!-- Post Display -->
    <?php if (!empty($postContent)): ?>
        <div class="post-card">
            <strong>Latest Post:</strong>
            <p><?= htmlspecialchars($postContent) ?></p>
        </div>

        <!-- Comment Form -->
        <div class="comments">
            <h3>Comments</h3>
            <form method="POST">
                <textarea name="comment_text" rows="2" placeholder="Write a comment..."></textarea>
                <button type="submit" name="submit_comment">Add Comment</button>
            </form>

            <!-- Display Comments -->
            <?php if (!empty($comments)): ?>
                <?php foreach ($comments as $c): ?>
                    <div class="comment-box">
                        <?= htmlspecialchars($c) ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#888;">No comments yet.</p>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <p class="no-post">No post found.</p>
    <?php endif; ?>
</div>

</body>
</html>


