<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $store    = isset($_POST['name']) ? trim($_POST['name']) : "";
    $password = isset($_POST['pass']) ? trim($_POST['pass']) : "";
    $role     = isset($_POST['role']) ? $_POST['role'] : "";

    /* Store Name => Password */
    $stores = [
        "giftbasket_city_center" => "city123",
        "giftbasket_newtown"     => "newtown123",
        "giftbasket_jadavpur"    => "jadavpur123",
        "giftbasket_dumdum"      => "dumdum123",
        "giftbasket_esplanade"   => "esplanade123"
    ];

    if ($role === "Add sales data") {

        if (array_key_exists($store, $stores) && $stores[$store] === $password) {
            header("Location: add_sale.php");
            exit;
        }
    }

    elseif ($role === "Add Expense data") {

        if (array_key_exists($store, $stores) && $stores[$store] === $password) {
            header("Location: add_expen.php");
            exit;
        }
    }

    elseif ($store === "admin" && $password === "admin123" && $role === "View Dashboard") {
        header("Location: dashboard.php");
        exit;
    }

    else {
        echo "Invalid store name, password, or role.";
    }
}
?>