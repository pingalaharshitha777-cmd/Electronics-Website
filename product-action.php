<?php
session_start();
include('dbconnection.php');

if (!empty($_SESSION["sess_user"])) {
    $productId = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

   

    if (isset($_POST['action'])) {
        switch ($_POST['action']) {

            case "add_to_wishlist":
                if (!empty($quantity)) {
                    $stmt = $con->prepare("SELECT * FROM productcrud WHERE ID = ?");
                    $stmt->bind_param('i', $productId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $productDetails = $result->fetch_object();
                    } else {
                        die("Product not found in database.");
                    }

                    if (!isset($_SESSION["wishlist_item"])) {
                        $_SESSION["wishlist_item"] = [];
                    }

                    if (isset($_SESSION["wishlist_item"][$productDetails->ID]["quantity"]) && empty($_SESSION["wishlist_item"][$productDetails->ID]["quantity"])) {
                        $_SESSION["wishlist_item"][$productDetails->ID]["quantity"] = 0;
                    }

                    if (array_key_exists($productDetails->ID, $_SESSION["wishlist_item"])) {
                        $_SESSION["wishlist_item"][$productDetails->ID]["quantity"] += $quantity;
                    } else {
                        $_SESSION["wishlist_item"][$productDetails->ID] = [
                            'ProductName' => $productDetails->ProductName,
                            'ID' => $productDetails->ID,
                            'quantity' => $quantity,
                            'Price' => $productDetails->Price,
                            'imagefile' => $productDetails->imagefile,
                            'userid' => $_SESSION["user_id"]
                        ];
                    }
                }
                header("Location: checkout.php");
                exit;
            
            case "remove_from_wishlist":
                if (!empty($_SESSION["wishlist_item"]) && isset($_SESSION["wishlist_item"][$productId])) {
                    unset($_SESSION["wishlist_item"][$productId]);
                    
                    if (empty($_SESSION["wishlist_item"])) {
                        unset($_SESSION["wishlist_item"]);
                    }
                }
                header("Location: checkout.php");
                exit;

            case "empty_wishlist":
                unset($_SESSION["wishlist_item"]);
                header("Location: checkout.php");
                exit;

            case "add_to_cart":
                if (!empty($quantity)) {
                    $stmt = $con->prepare("SELECT * FROM productcrud WHERE ID = ?");
                    $stmt->bind_param('i', $productId);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if ($result->num_rows > 0) {
                        $productDetails = $result->fetch_object();
                    } else {
                        die("Product not found in database.");
                    }

                    if (!isset($_SESSION["cart_item"])) {
                        $_SESSION["cart_item"] = [];
                    }

                    if (isset($_SESSION["cart_item"][$productDetails->ID]["quantity"]) && empty($_SESSION["cart_item"][$productDetails->ID]["quantity"])) {
                        $_SESSION["cart_item"][$productDetails->ID]["quantity"] = 0;
                    }

                    if (array_key_exists($productDetails->ID, $_SESSION["cart_item"])) {
                        $_SESSION["cart_item"][$productDetails->ID]["quantity"] += $quantity;
                    } else {
                        $_SESSION["cart_item"][$productDetails->ID] = [
                            'ProductName' => $productDetails->ProductName,
                            'ID' => $productDetails->ID,
                            'quantity' => $quantity,
                            'Price' => $productDetails->Price,
                            'imagefile' => $productDetails->imagefile,
                            'userid' => $_SESSION["user_id"]
                        ];
                    }
                }
                header("Location: checkout.php");
                exit;
            
            case "remove_from_cart":
                if (!empty($_SESSION["cart_item"]) && isset($_SESSION["cart_item"][$productId])) {
                    unset($_SESSION["cart_item"][$productId]);
                    
                    if (empty($_SESSION["cart_item"])) {
                        unset($_SESSION["cart_item"]);
                    }
                }
                header("Location: checkout.php");
                exit;

            case "empty_cart":
                unset($_SESSION["cart_item"]);
                header("Location: checkout.php");
                exit;
        }
    }
} else {
    header("Location: User/index.php"); // Redirect if not logged in
    exit;
}
?>
