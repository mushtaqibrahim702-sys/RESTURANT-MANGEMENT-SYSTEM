<?php
// User-defined functions (Lecture: Functions, Parameters, Default values)

// Form ka input saaf karta hai (extra spaces aur HTML tags hata deta hai)
function cleanInput($data) {
    return htmlspecialchars(trim($data));
}

// Menu ka ek item print karta hai.
// $imageFirst = true  -> image left, description right
// $imageFirst = false -> description left, image right
// $short parameter ka default value "" hai (optional)
function menuItem($img, $name, $price, $desc, $imageFirst = true, $short = "") {
    $layout = $imageFirst ? "Platter" : "Kabab";

    $card  = '<div class="menu-card">';
    $card .= '<div class="card-img"><img src="' . $img . '" alt="' . $name . '"></div>';
    $card .= '<div class="card-info"><h3>' . $name . '</h3>';
    if ($short != "") {
        $card .= '<p>' . $short . '</p>';
    }
    $card .= '<span class="price">' . CURRENCY . $price . '</span></div></div>';

    $text = '<div class="discription"><p>' . $desc . '</p></div>';

    echo '<div class="' . $layout . '">';
    if ($imageFirst) {
        echo $card . $text;
    } else {
        echo $text . $card;
    }
    echo '</div>';
}

// Team member card (About Us page)
function teamCard($name, $role) {
    echo '<div class="card">';
    echo '<img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="' . $name . '">';
    echo '<h3>' . $name . '</h3>';
    echo '<p>' . $role . '</p>';
    echo '</div>';
}
?>
