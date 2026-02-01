<?php
include "dbconnection.php";

$page = isset($_POST["page"]) ? $_POST["page"] : 1;
$sql = '';

if (isset($_POST["minimumPrice"], $_POST["maximumPrice"])) {
    $minimumPrice = $_POST["minimumPrice"];
    $maximumPrice = $_POST["maximumPrice"];
    $sql .= " Price BETWEEN '" . $minimumPrice . "' AND '" . $maximumPrice . "' ";
}

if (isset($_POST["brand"])) {
    $brand = $_POST["brand"];
    $brand = implode("','", $brand);
    $customSql = "Brand IN('" . $brand . "') ";
    $sql .= empty($sql) ? $customSql : "AND ($customSql)";
}

/*if (isset($_POST["category"])) {
    $category = $_POST["category"];
    $category = implode("','", $category);
    $customSql = "Category IN('" . $category . "') ";
    $sql .= empty($sql) ? $customSql : "AND ($customSql)";
}*/

if (isset($_POST["storagecapacity"])) {
    $storagecapacity = $_POST["storagecapacity"];
    $storagecapacity = implode("','", $storagecapacity);
    $customSql = "storagecapacity IN('" . $storagecapacity . "') ";
    $sql .= empty($sql) ? $customSql : "AND ($customSql)";
}



if (isset($_POST["searchKeyword"])) {
    $searchKeyword = $_POST["searchKeyword"];
    $customSql = "
    Category LIKE ('%" . $searchKeyword . "%') ||
    Brand LIKE ('%" . $searchKeyword . "%') ||
    ProductName LIKE ('%" . $searchKeyword . "%') ||
    Price LIKE ('%" . $searchKeyword . "%')";
    $sql .= empty($sql) ? $customSql : "AND ($customSql)";
}

//Pagination
$recordsPerPage = 9;
$recordsFetched = ($page - 1) * $recordsPerPage;  
$totalRecords = mysqli_num_rows(mysqli_query($con,"SELECT * FROM productcrud WHERE $sql AND Category='Smartphones'"));
$totalPages = ceil($totalRecords / $recordsPerPage);

$completeSql = "SELECT * FROM productcrud WHERE Category='Smartphones' AND $sql ORDER BY ID DESC  LIMIT $recordsFetched,$recordsPerPage ";
$query = mysqli_query($con, $completeSql);
$products = '';
$paginationData = '';

// Previous Page Link
if ($page > 1) {
    $paginationData .= '<li><a data-page="' . ($page - 1) . '" class="page-link"><i class="fa fa-angle-left"></i></a></li>';   // when we click on the arrow symbol(left arrow), it will highlight the previous page.

}     

// Page Number Links
for ($i = 1; $i <= $totalPages; $i++) {
    $active = ($i == $page) ? "active" : "";
    $paginationData .= '<li class="' . $active . '"><a data-page="' . $i . '" class="page-link">' . $i . '</a></li>';
}

// Next Page Link
if ($totalPages > $page) {
    $paginationData .= '<li><a data-page="' . ($page + 1) . '" class="page-link"><i class="fa fa-angle-right"></i></a></li>';
}

// Wrap in the final container if there's any pagination data
$pagination = $paginationData ? '<br><br><br><br><div class="store-filter clearfix"><ul class="store-pagination">' . $paginationData . '</ul></div>' : '';


while ($row = mysqli_fetch_array($query)) {
    $product_image = $row["imagefile"];
    $image_src = 'Admin/dashboard/profilepics/' . $product_image;

    $products .= '

                            <div class="col-md-4 col-xs-6">
                                <div class="product">
                                    <div class="product-img">
                                        <img src="' . $image_src . '" alt="Image">
                                    </div>
                                    <div class="product-body">
                                        <p class="product-category">Category</p>
                                        <h3 class="product-name"> ';
                                        $productName = $row["ProductName"];
                                        $words = explode(' ', $productName);
                                        $shortName = implode(' ', array_slice($words, 0, 3));

                                        if (count($words) > 3) {
                                        $shortName .= '...';
                                        }

    $products .= '  <a href="#">' . $shortName . '</a>
                                        
                                        <h4 class="product-price">₹' . number_format($row["Price"],2) . '&nbsp;<del class="product-old-price">₹990.00</del></h4>
                                        <div class="product-rating">
                                        <div class="product-rating">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </div>
                                        </div>
                                        <div class="product-btns">
                                            
                                            <form method="POST" action="product-action.php" style="display: inline;">
        <input type="hidden" name="id" value="'.$row['ID'].'">
        <button type="submit" name="action" value="add_to_wishlist" style="border: none; background: none; cursor: pointer;">
            <i class="fa fa-heart-o"></i>
        </button>
    </form>
                                            
                                          <button class="quick-view"><a href="Admin/dashboard/profilepics/'.$row['imagefile']. '"><i class="fa fa-eye"></i><span class="tooltipp">quick view</span></button>
                                        </div>
                                    </div>
                                    <div class="add-to-cart">
                                        <button class="add-to-cart-btn"><a href="product.php?pid='.$row['ID'].'"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                    </div>
                                </div>
                            </div>';
}

if(!mysqli_num_rows($query)) $products .= '<br><br><br><br><div class="card min-h-400px col-lg-12">
    <div div="" class="card-body justify-align-center less-container">
        <center><img style="width: auto;opacity: .5;"
                 src="Admin/images/product_not_found.jpeg" alt=""></div>
        </center>
    </div>
</div>';

$output = new stdClass;
$output->products = $products;
$output->pagination = $pagination;
echo json_encode($output);

?>