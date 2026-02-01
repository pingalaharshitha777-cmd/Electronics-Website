(() => {

    $(".card-header").on("click", (e) => {
        const t = $(e.target); // t = this
        const cardBody = t.next(".card-body");
        const cardToolbar = t.find("> .card-toolbar");

        if (cardToolbar.hasClass("drop-inactive")) {
            cardToolbar.addClass("drop-active").removeClass("drop-inactive");
            cardBody.slideDown();
        } else {
            cardToolbar.addClass("drop-inactive").removeClass("drop-active");
            cardBody.slideUp();
        }
    });  

    // Price input fields change event
    $("#price-min").on("input", function() {
        var minVal = $(this).val();
        $("#price-slider").slider("values", 0, minVal);
        updatePriceFilter(minVal, $("#price-max").val());
    });

    $("#price-max").on("input", function() {
        var maxVal = $(this).val();
        $("#price-slider").slider("values", 1, maxVal);
        updatePriceFilter($("#price-min").val(), maxVal);
    });

    // Increment and decrement for price inputs
  /*  $(".qty-up").on("click", function() {
        var $input = $(this).siblings("input");
        $input.val(parseInt($input.val()) + 1);
        $input.trigger("input");
    });

    $(".qty-down").on("click", function() {
        var $input = $(this).siblings("input");
        $input.val(parseInt($input.val()) - 1);
        $input.trigger("input");
    });  */

    //Price Slider Using jquery-ui.js
    const min = parseInt($('#price-min').val());
    const max = parseInt($('#price-max').val());
     $("#price_range").slider({
        range: true,
        min: min,
        max: max,
        values: [min, max],
        slide: function(event, ui) {
            $('#price_text').html("₹" + ui.values[0] + ' - ' + "₹" + ui.values[1]);
            $("#price-min").val(ui.values[0]);
            $("#price-max").val(ui.values[1]);
            filterProduct(1);
        }  
    });

    $('input[type=checkbox]').on("click", () => filterProduct(1));
    $("input#searchKeyword").on('keyup input', () => filterProduct(1));
    $(document).on('click', '.page-link', (e) => filterProduct($(e.currentTarget).data("page")));

    const checkboxFilter = selector => {
        const filter = [];
        $('[data-filter=' + selector + ']:checked').each(function () {
            filter.push($(this).val());
        });
        return filter;
    }

    const filterProduct = page => {
        const minimumPrice = $('#price-min').val();
        const maximumPrice = $('#price-max').val();
        console.log(minimumPrice);
        console.log(maximumPrice);
        const brand = checkboxFilter('brand');
       // const category = checkboxFilter('category');
      // const storagecapacity = checkboxFilter('storagecapacity');
        const searchKeyword = $('#searchKeyword').val();
        $.ajax({
            url: "fetch_headphones_data.php",
            method: "POST",
            data: {
                page: page,
                minimumPrice: minimumPrice,
                maximumPrice: maximumPrice,
                brand: brand,
               // category: category,
              // storagecapacity: storagecapacity,
                searchKeyword: searchKeyword
            },
            beforeSend:function () {
                $("#productsContainer").html(`<div class="card min-h-400px col-lg-12">
                                            <div class="card-body justify-align-center">
                                                <div class="spinner-border" role="status"></div>
                                            </div>
                                        </div>`);
            $("#pagination").html('');
              },
            success: function (res) {
                try {
                     res = JSON.parse(res)
                    const products = res.products;
                    const pagination = res.pagination;
                    
                    $("#productsContainer").html(products);
                    $("#pagination").html(pagination);
                } catch (e) {
                    alert(e);
                }
            },
            error: function () {
                alert("Error in sending request");
            }
        })
    }
    filterProduct(1);
})();
