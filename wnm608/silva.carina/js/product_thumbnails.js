$(() => {
	$(".images-thumbs img").on("mouseenter click", function (e) {
		let src = $(this).attr("src");
		$(".images-main img").attr("src", src);
	});
});