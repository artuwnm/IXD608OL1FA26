const showResults = d => {
	$(".product_list").html(
		d.error?d.error :
		d.result.length?listItemTemplate(d.result) :
		'No Results'
	);
};

$(() => {
	const c = new URLSearchParams(location.search).get("collection");

	if (!c) query({type:'products_all'}).then(showResults);

	$("#product-search").on("submit", function(e){
		e.preventDefault();
		let search = $(this).find("input").val();
		query({type:'product_search', search:search}).then(showResults);
	})

	$("[data-filter]").on("click",function(e){
		let column = $(this).data("filter");
		let value = $(this).data("value");

		query(
			value ==""? {type:'products_all'}:
			{type:'product_filter', column:column, value:value}
		).then(showResults);
	})
	
	$(".js-sort").on("change", function(e){
		query(
			this.value==1 ? {type:'product_sort', column:'date_created', dir:'DESC'} :
			this.value==2 ? {type:'product_sort', column:'is_featured', dir:'DESC'} :
			this.value==3 ? {type:'product_sort', column:'price', dir:'ASC'} :
			this.value==4 ? {type:'product_sort', column:'price', dir:'DESC'} :
			                {type:'product_sort', column:'title', dir:'ASC'}
		).then(showResults);
	})

	if (c) $(`[data-filter][data-value="${c}"]`).trigger("click");
})