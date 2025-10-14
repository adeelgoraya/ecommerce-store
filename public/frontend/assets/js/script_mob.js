const site_url = "http://127.0.0.1:8000/";

 $("body").on("keyup","#search_mob", function(){

 	let text = $("#search_mob").val();
 	//console.log(text);

 	if (text.length > 0) {
 		$.ajax({
 			data: {search:text},
 			url : site_url + "search-product-mob",
 			method: 'post',
 			beforSend : function(request){
 				return request.setRequestHeader('X-CSRF-TOKEN',("meta[name='csrf-token']"))
 			},

 			success:function(result){
 				$("#searchProductsmob").html(result);

 			}
 		}); //End Ajax

 	}// end if

 	if (text.length < 1) $("#searchProductsmob").html("");

 });
