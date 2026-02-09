<?php
// Start the session
session_start();

// Handle form submission for the "secret"
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['secret'])) {
        $_SESSION['secret'] = htmlspecialchars($_POST['secret']);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Familiar Faces</title>
    <style>
        /* General Body Styling */
        body {
            font-family: 'Trebuchet MS', Arial, sans-serif;
            background: url('https://rip.ie/leaf-background.png') repeat;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 0 auto;
            padding-bottom: 60px;
        }

        /* Header */
        header {
            background: linear-gradient(to bottom, #6699cc, #336699);
            color: white;
            text-align: center;
            padding: 25px 0;
            border-bottom: 5px solid #ffcc33;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
            margin-bottom: 30px;
        }

        header h1 {
            font-size: 42px;
            text-shadow: 2px 2px 4px #000;
            margin: 0;
            letter-spacing: 2px;
            font-weight: bold;
        }

        header p {
            font-style: italic;
            margin: 5px 0 0;
            font-size: 16px;
        }

        /* Form styling */
        .form-container {
            background: linear-gradient(to bottom, #ffffff, #f0f0f0);
            padding: 20px;
            margin: 20px auto;
            border: 2px solid #336699;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .form-container h2 {
            color: #336699;
            font-size: 24px;
            margin-top: 0;
            border-bottom: 2px dotted #ccc;
            padding-bottom: 10px;
        }

        form {
            margin: 0;
            padding: 0;
        }

        form label {
            font-weight: bold;
            font-size: 18px;
            color: #333;
            display: block;
            margin-bottom: 10px;
        }

        form input {
            font-size: 16px;
            padding: 8px 12px;
            width: 70%;
            border: 2px solid #999;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        form button {
            font-size: 16px;
            font-weight: bold;
            padding: 8px 20px;
            margin: 10px;
            border: 2px solid #336699;
            border-radius: 5px;
            background: linear-gradient(to bottom, #6699cc, #336699);
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        form button:hover {
            background: linear-gradient(to bottom, #336699, #003366);
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.5);
        }

        /* Displaying the secret */
        .secret-container {
            background: linear-gradient(to bottom, #ffffcc, #ffff99);
            padding: 15px;
            margin: 20px auto;
            text-align: center;
            border: 3px solid #ffcc33;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .secret-container h2 {
            color: #cc6600;
            font-size: 24px;
            margin-top: 0;
        }

        .secret-container p {
            font-size: 18px;
            color: #990000;
            font-weight: bold;
            padding: 10px;
            background-color: white;
            border: 1px dashed #cc6600;
            display: inline-block;
        }

        /* County List Styling */
        .county-list {
            background: linear-gradient(to bottom, #f0f0f0, #e0e0e0);
            padding: 20px;
            border: 3px solid #336699;
            border-radius: 10px;
            width: 90%;
            margin: 20px auto;
            text-align: center;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .county-list h2 {
            color: #336699;
            font-size: 24px;
            margin-top: 0;
            border-bottom: 2px dotted #ccc;
            padding-bottom: 10px;
        }

        .county-wrapper {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }

        .county-list a {
            text-decoration: none;
            color: #003366;
            font-weight: bold;
            background: linear-gradient(to bottom, #ffcc33, #ff9900);
            padding: 8px 15px;
            border: 2px solid #cc6600;
            border-radius: 5px;
            display: inline-block;
            transition: all 0.3s;
        }

        .county-list a:hover {
            background: linear-gradient(to bottom, #ff9900, #cc6600);
            color: #fff;
            transform: scale(1.05);
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.5);
        }

        /* Image container styling */
        .county-images-title {
            text-align: center;
            color: #336699;
            font-size: 28px;
            margin: 30px 0 20px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
            background: linear-gradient(to right, transparent, #e0e0e0, transparent);
            padding: 10px;
        }

        .images-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 20px auto;
            padding: 15px;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 10px;
            border: 2px solid #ccc;
        }

        .image-card {
            position: relative;
            transition: all 0.3s;
        }

        .image-card:hover {
            transform: scale(1.05);
            z-index: 1;
        }

        .images-container img {
            max-width: 180px;
            height: auto;
            border: 3px solid white;
            padding: 3px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
            border-radius: 8px;
            background-color: white;
            transition: all 0.3s;
        }

        .images-container img:hover {
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.7);
        }

        /* Footer */
        footer {
            background: linear-gradient(to bottom, #336699, #003366);
            color: white;
            text-align: center;
            padding: 15px;
            position: fixed;
            width: 100%;
            bottom: 0;
            box-shadow: 0 -3px 10px rgba(0, 0, 0, 0.3);
            border-top: 3px solid #ffcc33;
        }

        footer p {
            margin: 0;
            font-size: 14px;
        }

        /* Divider */
        hr {
            border: 0;
            height: 2px;
            background-image: linear-gradient(to right, transparent, #336699, transparent);
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <header>
        <h1>Familiar Faces</h1>
        <p>Memories from the counties of Ireland</p>
    </header>

    <div class="container">
        <!-- Form to set the secret -->
        <div class="form-container">
            <h2>Your Personal Secret</h2>
            <form method="post" action="">
                <label for="secret">Enter your secret:</label>
                <input type="text" name="secret" id="secret" required>
                <button type="submit">Store Secret</button>
            </form>
        </div>

        <!-- Display the stored secret -->
        <?php if (isset($_SESSION['secret'])): ?>
            <div class="secret-container">
                <h2>Your Secret:</h2>
                <p><?php echo $_SESSION['secret']; ?></p>
            </div>
        <?php else: ?>
            <div class="secret-container">
                <h2>No Secret Set</h2>
            </div>
        <?php endif; ?>

        <hr>

        <?php
        // Display list of counties (directories under ./images)
        $imageDirectory = './images';
        $counties = array_filter(glob($imageDirectory . '/*'), 'is_dir');

        if (empty($counties)) {
            echo '<p>No counties available.</p>';
        } else {
            echo '<div class="county-list"><h2>Select a County:</h2><div class="county-wrapper">';
            foreach ($counties as $county) {
                $countyName = basename($county);
                echo '<a href="?county=' . urlencode($countyName) . '">' . htmlspecialchars($countyName) . '</a>';
            }
            echo '</div></div>';
        }

        // Display images if a county is selected
        if (isset($_GET['county'])) {
            $county = $_GET['county'];
            $countyPath = './images/' . $county;
            
            if (is_dir($countyPath)) {
                $images = array_filter(scandir($countyPath), function($item) {
                    return !is_dir('./images/' . $item);
                });

                echo '<h1 class="county-images-title">Images from ' . htmlspecialchars($county) . '</h1>';
                if (empty($images)) {
                    echo '<p>No images available in this county.</p>';
                } else {
                    echo '<div class="images-container">';
                    foreach ($images as $image) {
                        echo '<div class="image-card"><img src="' . $countyPath . "/" . htmlspecialchars($image) . '" alt="Image"></div>';
                    }
                    echo '</div>';
                }
            } else {
                echo '<p>Invalid county selected.</p>';
            }
        }
        ?>
    </div>

    <footer>
        <p>&copy; 2000s Familiar Faces. All rights reserved. | Est. 2003</p>
    </footer>
</body>
</html>