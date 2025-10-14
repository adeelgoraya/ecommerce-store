
<script type="text/javascript">

    $.ajaxSetup({
        headers:{
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
        }
    })
    /// Start product view with Modal
    function productView(productId){
        $.ajax({
        method:'GET',
        url:"{{ route('load-product-modal', ':productId') }}".replace(':productId',productId),

        success:function(data){
        //    console.log(data);
           $('#pname').text(data.product.product_name);
        $('#pprice').text(data.product.selling_price);
        $('#pcode').text(data.product.product_code);
        $('#pcategory').text(data.product.category.category_name);
        $('#pbrand').text(data.product.brand.brand_name);
        $('#pimage').attr('src','/'+data.product.product_thambnail );
        $('#product_id').val(productId);
        // Product Price
        if (data.product.discount_price == null) {
            // $('#pprice').text('');
            $('#oldprice').text('');
            $('#pprice').text(data.product.selling_price);
        }else{
            $('#pprice').text(data.product.discount_price);
            $('#oldprice').text(data.product.selling_price);
        } // end else

            /// Start Stock Option
            if (data.product.product_qty > 0) {
            $('#aviable').text('');
            $('#stockout').text('');
            $('#aviable').text('aviable');
        }else{
            $('#aviable').text('');
            $('#stockout').text('');
            $('#stockout').text('stockout');
        }
        ///End Start Stock Option
         ///Size
         $('select[name="size"]').empty();
         $.each(data.size,function(key,value){
            $('select[name="size"]').append('<option value="'+value+' ">'+value+'  </option')
            if (data.size == "") {
                $('#sizeArea').hide();
            }else{
                 $('#sizeArea').show();
            }
         }) // end size
                 ///Color
           $('select[name="color"]').empty();
         $.each(data.color,function(key,value){
            $('select[name="color"]').append('<option value="'+value+' ">'+value+'  </option')
            if (data.color == "") {
                $('#colorArea').hide();
            }else{
                 $('#colorArea').show();
            }
         }) // end size
        },

    })
    }


    function addToCart(){
 var product_name = $('#pname').text();
 var id = $('#product_id').val();
 var color = $('#color option:selected').text();
 var size = $('#size option:selected').text();
 var quantity = $('#qty').val();
 $.ajax({
        method:'POST',
        dataType : 'json',
        url:"{{ route('add-to-cart', ':id') }}".replace(':id',id),
        data:{
        color:color, size:size, quantity:quantity,product_name:product_name
    },
    success:function(data){
        wishlist();
        miniCart();
        minimobCart();
        $('#closeModal').click();
        // console.log(data)
              // Start Message
              const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',
              icon: 'success',
              showConfirmButton: false,
              timer: 3000
        })
        if ($.isEmptyObject(data.error)) {

                Toast.fire({
                type: 'success',
                title: data.success,
                })
        }else{

       Toast.fire({
                type: 'error',
                title: data.error,
                })
            }
    }
 })
}

</script>
<script type="text/javascript">
function addToCartDetails(productId) {
    var product_name = $('#dpname').text();
    var color = $('#dcolor').val();
    var size = $('#dsize').val();
    var quantity = $('#dqty').val();

  // Check if size is selected
if (  size == 'Choose Model') {
    toastr.error("Please select a model before adding to the cart.");
    return; // Stop the function if size is not selected
}

    $.ajax({
        method: 'POST',
        dataType: 'json',
        url: "{{ route('pdetail-add-to-cart', ':productId') }}".replace(':productId', productId),
        data: {
            color: color,
            size: size,
            quantity: quantity,
            product_name: product_name
        },
        success: function (data) {
            miniCart();
            minimobCart();
            $('#closeModal').click();

            // Toastr setup
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };

            if ($.isEmptyObject(data.error)) {
                // Success toastr
                toastr.success(data.success);
            } else {
                // Error toastr
                toastr.error(data.error);
            }
        },
        error: function (xhr, status, error) {
            // Handle AJAX errors
            toastr.error("Something went wrong! Please try again.");
            console.log(xhr.responseText);  // Check for more details in console
        }
    });
}



// function addToCartDetails(productId){
//     var product_name = $('#dpname').text();
// //  var id = $('#dproduct_id').val();
// //  var color = $('#dcolor option:selected').text();
// //  var size = $('#dsize option:selected').text();
// var color = $('#dcolor').val();
// var size = $('#dsize').val();
//  var quantity = $('#dqty').val();
//   // Check if size is selected
//   if (size == '' || size == 'null' || size == 'Select Size') {
//         toastr.error("Please select a size before adding to the cart.");
//         return; // Stop the function if size is not selected
//     }
//  $.ajax({
//         method:'POST',
//         dataType : 'json',
//         url:"{{ route('pdetail-add-to-cart', ':productId') }}".replace(':productId',productId),
//         data:{
//         color:color, size:size, quantity:quantity,product_name:product_name
//     },
//     success:function(data){
//         miniCart();
//         minimobCart();
//         $('#closeModal').click();
//          // Toastr setup
//          toastr.options = {
//                 "closeButton": true,
//                 "progressBar": true,
//                 "positionClass": "toast-top-right",
//                 "timeOut": "3000"
//             };
//         // console.log(data)
//               // Start Message
//               const Toast = Swal.mixin({
//               toast: true,
//               position: 'top-end',
//               icon: 'success',
//               showConfirmButton: false,
//               timer: 3000
//         })
//         if ($.isEmptyObject(data.error)) {

//                 Toast.fire({
//                 type: 'success',
//                 title: data.success,
//                 })
//         }else{

//        Toast.fire({
//                 type: 'error',
//                 title: data.error,
//                 })
//             }
//     }
//  })
// }
// </script>
<script type="text/javascript">
function miniCart(){

$.ajax({
method:'Get',
url:"{{ route('get-mini-cart') }}",
dataType: 'json',
success:function(response){
    $('span[id="cartSubTotal"]').text(response.cartTotal);
    $('#cartQty').text(response.cartQty);
        // console.log(response)
        var miniCart = ""
    $.each(response.carts, function(key,value){
       miniCart += ` <ul>
        <li>
            <div class="shopping-cart-img">
                <a href="shop-product-right.html"><img alt="Nest" src="/${value.options.image} " style="width:50px;height:50px;" /></a>
            </div>
            <div class="shopping-cart-title" style="margin: -73px 74px 14px; width" 146px;>
                <h4><a href=""> ${value.name} </a></h4>
                <h4><span>${value.qty} × </span>${value.price}</h4>
            </div>
            <div class="shopping-cart-delete" style="margin: -85px 1px 0px;">
                <a type="submit" onclick="removeMiniCart('${value.rowId}')"><i class="fi-rs-cross-small"></i></a>

            </div>
        </li>
    </ul>
    <hr><br>
           `
      });
      $('#miniCart').html(miniCart);
    }

})
}
miniCart();
 </script>
<script type="text/javascript">
function minimobCart(){

$.ajax({
method:'Get',
url:"{{ route('get-mini-cart') }}",
dataType: 'json',
success:function(response){
    $('span[id="cartSubTotal"]').text(response.cartTotal);
    $('#cartQtymob').text(response.cartQty);
        // console.log(response)
        var minimobCart = ""
    $.each(response.carts, function(key,value){
        minimobCart += ` <ul>
        <li>
            <div class="shopping-cart-img">
                <a href="shop-product-right.html"><img alt="Nest" src="/${value.options.image} " style="width:50px;height:50px;" /></a>
            </div>
            <div class="shopping-cart-title" style="margin: -73px 74px 14px; width" 146px;>
                <h4><a href="shop-product-right.html"> ${value.name} </a></h4>
                <h4><span>${value.qty} × </span>${value.price}</h4>
            </div>
            <div class="shopping-cart-delete" style="margin: -85px 1px 0px;">
                <a type="submit" onclick="removeMiniCart('${value.rowId}')"><i class="fi-rs-cross-small"></i></a>

            </div>
        </li>
    </ul>
    <hr><br>
           `
      });
      $('#minimobCart').html(minimobCart);
    }

})
}
minimobCart();
 </script>

<script type="text/javascript">


function removeMiniCart(rowId){
    $.ajax({
        method:'get',
        url:"{{ route('remove.mini.cart',':rowId') }}".replace(':rowId',rowId),
        success:function(data){
            miniCart();
            minimobCart();
                            // Start Message

        const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 6000
        })
        if ($.isEmptyObject(data.error)) {

                Toast.fire({
                type: 'success',
                icon: 'success',
                title: data.success,
                })

        }else{

       Toast.fire({
                type: 'error',
                icon: 'error',
                title: data.error,
                })
            }

          // End Message
        },
    })


}
</script>

<script type="text/javascript">


function addToWishList(productId){
    $.ajax({
        method:'POST',
        url:"{{ route('add-wishlist',':productId') }}".replace(':productId',productId),
        success:function(data){
            wishlist()
                            // Start Message

        const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 6000
        })
        if ($.isEmptyObject(data.error)) {

                Toast.fire({
                type: 'success',
                icon: 'success',
                title: data.success,
                })

        }else{

       Toast.fire({
                type: 'error',
                icon: 'error',
                title: data.error,
                })
            }

          // End Message
        },
    })


}
</script>

<script type="text/javascript">
function wishlist(){
    $.ajax({
        method:'Get',
        url:"{{ route('get-wishlist') }}",
        dataType: 'json',
        success:function(response){

            $('#wishQty').text(response.wishQty);
            $('#wishQtymob').text(response.wishQty);

            var rows = ""
               $.each(response.wishlist, function(key,value){
    rows += `<tr class="pt-30">
                    <td class="custome-checkbox pl-30">

                    </td>
                    <td class="image product-thumbnail pt-40"><img src="/${value.product.product_thambnail}" alt="#" /></td>
                    <td class="product-des product-name">
                        <h6><a class="product-name mb-10" >${value.product.product_name} </a></h6>
                        <div class="product-rate-cover">
                            <div class="product-rate d-inline-block">
                                <div class="product-rating" style="width: 90%"></div>
                            </div>
                            <span class="font-small ml-5 text-muted"> (4.0)</span>
                        </div>
                    </td>
                    <td class="price" data-title="Price">
                    ${value.product.discount_price == null
                    ? `<h3 class="text-brand">$${value.product.selling_price}</h3>`
                    :`<h3 class="text-brand">$${value.product.discount_price}</h3>`
                    }

                    </td>
                    <td class="text-center detail-info" data-title="Stock">
                        ${value.product.product_qty > 0
                            ? `<span class="stock-status in-stock mb-0"> In Stock </span>`
                            :`<span class="stock-status out-stock mb-0">Stock Out </span>`
                        }

                    </td>

                    <td class="action text-center" data-title="Remove">
  <a type="submit" class="text-body" id="" onclick="wishlistRemove('${value.id}')" ><i class="fi-rs-trash"></i></a>                        </td>
                </tr> `
   });
   $('#wishlist').html(rows);

        }
    })


}
wishlist()


// Wishlist Remove Start
function wishlistRemove(id){
        $.ajax({
            method:'GET',
            url:"{{ route('remove.wishlist',':id') }}".replace(':id',id),
            dataType: 'json',
            success:function(data){
            wishlist();
                 // Start Message
        const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',

              showConfirmButton: false,
              timer: 3000
        })
        if ($.isEmptyObject(data.error)) {

                Toast.fire({
                type: 'success',
                icon: 'success',
                title: data.success,
                })
        }else{

       Toast.fire({
                type: 'error',
                icon: 'error',
                title: data.error,
                })
            }
          // End Message
            }
        })
    }
// Wishlist Remove End
</script>

<!--  /// End Load Wishlist Data -->
</script>


<!--  // Start Load MY Cart // -->
<script type="text/javascript">
function cart(){
$.ajax({
     method:'GET',
     dataType: 'json',
     url:"{{ route('get-cart') }}",
   success:function(response){
       // console.log(response)

   var rows = ""
   $.each(response.carts, function(key,value){
      rows += `<tr class="pt-30">
       <td class="custome-checkbox pl-30">

       </td>
       <td class="image product-thumbnail pt-40"><img src="/${value.options.image} " alt="#"></td>
       <td class="product-des product-name">
           <h6 class="mb-5"><a class="product-name mb-10 text-heading" href="shop-product-right.html">${value.name} </a></h6>

       </td>
       <td class="price" data-title="Price">
           <h4 class="text-body">$${value.price} </h4>
       </td>
         <td class="price" data-title="Price">
         ${value.options.color == null
           ? `<span>.... </span>`
           : `<h6 class="text-body">${value.options.color} </h6>`
         }
       </td>
          <td class="price" data-title="Price">
         ${value.options.size == null
           ? `<span>.... </span>`
           : `<h6 class="text-body">${value.options.size} </h6>`
         }
       </td>
       <td class="text-center detail-info" data-title="Stock">
           <div class="detail-extralink mr-15">
               <div class="detail-qty border radius">
                   <a type="submit" onclick="cartDecrement('${value.rowId}')" class="qty-down"><i class="fi-rs-angle-small-down"></i></a>

 <input type="text" name="quantity" class="qty-val" value="${value.qty}" min="1">
                   <a type="submit" onclick="cartIncrement('${value.rowId}')" class="qty-up"><i class="fi-rs-angle-small-up"></i></a>
               </div>
           </div>
       </td>
       <td class="price" data-title="Price">
           <h4 class="text-brand">$${value.subtotal} </h4>
       </td>
       <td class="action text-center" data-title="Remove"><a onclick="cartRemove('${value.rowId}')" class="text-body"><i class="fi-rs-trash"></i></a></td>
   </tr>`
     });
       $('#cartPage').html(rows);
   }
})
}
cart();
</script>
<!--  // End Load MY Cart // -->



<script type="text/javascript">
// Cart Remove Start
function cartRemove(id){
        $.ajax({
            method:'GET',
            url:"{{ route('cart-remove',':id') }}".replace(':id',id),
            dataType: 'json',
            success:function(data){
                cart();
                miniCart();
                minimobCart();
                couponCalculation();
                 // Start Message
        const Toast = Swal.mixin({
              toast: true,
              position: 'top-end',

              showConfirmButton: false,
              timer: 3000
        })
        if ($.isEmptyObject(data.error)) {

                Toast.fire({
                type: 'success',
                icon: 'success',
                title: data.success,
                })
        }else{

       Toast.fire({
                type: 'error',
                icon: 'error',
                title: data.error,
                })
            }
          // End Message
            }
        })
    }
// Cart Remove End
</script>


<script type="text/javascript">
// Cart INCREMENT End
function cartIncrement(rowId){
$.ajax({
    method:'GET',
    dataType: 'json',
    url:"{{ route('cart-increment',':rowId') }}".replace(':rowId',rowId),
    success:function(data){
        cart();
        miniCart();
        minimobCart();
        couponCalculation();
    }
});
}
</script>
<script type="text/javascript">
// Cart Decrement Start
function cartDecrement(rowId){
$.ajax({
    method:'GET',
    dataType: 'json',
    url:"{{ route('cart-decrement',':rowId') }}".replace(':rowId',rowId),
    success:function(data){
        cart();
        miniCart();
        minimobCart();
        couponCalculation();
    }
});
}
// Cart Decrement End
</script>


<!--  ////////////// Start Apply Coupon ////////////// -->
<script type="text/javascript">

function applyCoupon(){
  var coupon_name = $('#coupon_name').val();
          $.ajax({
            method:'POST',
            url:"{{ route('apply-coupon') }}",
            dataType: 'json',
             data: {coupon_name:coupon_name},
            //   url: "/coupon-apply",
              success:function(data){
                couponCalculation();
                if (data.validity == true) {
                    $('#couponField').hide();
                }
                   // Start Message
          const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',

                showConfirmButton: false,
                timer: 3000
          })
          if ($.isEmptyObject(data.error)) {

                  Toast.fire({
                  type: 'success',
                  icon: 'success',
                  title: data.success,
                  })
          }else{

         Toast.fire({
                  type: 'error',
                  icon: 'error',
                  title: data.error,
                  })
              }
            // End Message
              }
          })
      }

      // Start CouponCalculation Method
 function couponCalculation(){
    $.ajax({
        method:'GET',
        dataType: 'json',
        url:"{{ route('coupon-calculation') }}",
        success:function(data){
            if (data.total) {
            $('#couponCalField').html(
                ` <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Subtotal</h6>
                </td>
                <td class="cart_total_amount">
                    <h4 class="text-brand text-end">$${data.total}</h4>
                </td>
            </tr>

            <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Grand Total</h6>
                </td>
                <td class="cart_total_amount">
                    <h4 class="text-brand text-end">$${data.total}</h4>
                </td>
            </tr>
              <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Shipping</h6>
                </td>
                <td class="cart_total_amount">
                    <h5 class="text-heading text-end">Free</h4</td>
                        </tr>
            ` )
        }else{
            $('#couponCalField').html(
                `<tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Subtotal</h6>
                </td>
                <td class="cart_total_amount">
                    <h4 class="text-brand text-end">$${data.subtotal}</h4>
                </td>
            </tr>


            <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Coupon </h6>
                </td>
                <td class="cart_total_amount">
<h6 class="text-brand text-end">${data.coupon_name} <a type="submit" onclick="couponRemove()"><i class="fi-rs-trash"></i> </a> </h6>                    </td>
            </tr>
            <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Discount Amount  </h6>
                </td>
                <td class="cart_total_amount">
<h4 class="text-brand text-end">$${data.discount_amount}</h4>
                </td>
            </tr>
            <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Grand Total </h6>
                </td>
                <td class="cart_total_amount">
      <h4 class="text-brand text-end">$${data.total_amount}</h4>
                </td>
            </tr>
              <tr>
                <td class="cart_total_label">
                    <h6 class="text-muted">Shipping</h6>
                </td>
                <td class="cart_total_amount">
                    <h5 class="text-heading text-end">Free</h4</td>
                        </tr>`
                )
        }
        }
    })
 }
couponCalculation();
 // Start CouponCalculation Method

 // Start CouponCalculation Method


</script>
 <!--  ////////////// End Apply Coupon ////////////// -->



 <script type="text/javascript">
    // Coupon Remove Start
  function couponRemove(){
            $.ajax({
                method:'GET',
                url:"{{ route('coupon-remove') }}",
                dataType: 'json',
                success:function(data){
                   couponCalculation();
                   $('#couponField').show();
                     // Start Message
            const Toast = Swal.mixin({
                  toast: true,
                  position: 'top-end',

                  showConfirmButton: false,
                  timer: 3000
            })
            if ($.isEmptyObject(data.error)) {

                    Toast.fire({
                    type: 'success',
                    icon: 'success',
                    title: data.success,
                    })
            }else{

           Toast.fire({
                    type: 'error',
                    icon: 'error',
                    title: data.error,
                    })
                }
              // End Message
                }
            })
        }
// Coupon Remove End
</script>
