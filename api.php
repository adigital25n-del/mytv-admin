<?php 
    header('Content-Type: application/json; charset=utf-8');
    require('db.php');
    $conn->set_charset("utf8");

    // భద్రత కోసం API Key చెక్ చేయడం (Optional but Recommended)
    if(isset($_GET['key'])) {
        $key = $_GET['key'];
        // ఇక్కడ మీ సెట్టింగ్స్ లో ఉన్న API Key తో చెక్ చేయండి
    }

    $response = array();

    // 1. ఒకవేళ కేటగిరీల వారీగా కావాలంటే: api.php?cat=Sports
    if(isset($_GET['cat'])){
        $cat = $_GET['cat'];
        $stmt = $conn->prepare("SELECT name, thumbnail, live_url, description FROM channels WHERE category = ? ORDER BY id DESC");
        $stmt->bind_param("s", $cat);
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()){
            $response[] = $row; 
        }
    }

    // 2. అన్ని ఛానెల్స్ కావాలంటే: api.php?get_channels=all
    else if(isset($_GET['get_channels'])){
        $result = $conn->query("SELECT name, thumbnail, live_url, category FROM channels ORDER BY id DESC");
        while($row = $result->fetch_assoc()){
            $response[] = $row; 
        }
    }

    // 3. కేవలం కేటగిరీ లిస్ట్ కావాలంటే: api.php?get_categories=all
    else if(isset($_GET['get_categories'])){
        $result = $conn->query("SELECT name, image_url FROM categories ORDER BY id DESC");
        while($row = $result->fetch_assoc()){
            $response[] = $row; 
        }
    }

    // JSON అవుట్‌పుట్ - ఇది మాత్రమే APK కి కనిపిస్తుంది
    if (!empty($response)) {
        echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } else {
        echo json_encode(array('status' => 'error', 'message' => 'No data found'));
    }

    $conn->close();
?>