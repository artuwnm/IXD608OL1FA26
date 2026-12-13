// Product photos: clicking a smaller photo swaps it with the big one.

$(".thumb").on("click", function() {
	var big = $("#gallery-big");
	var bigSrc = big.attr("src");

	big.attr("src", $(this).attr("src"));
	$(this).attr("src", bigSrc);
});
