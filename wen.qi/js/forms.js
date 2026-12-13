// The newsletter forms and the contact form only show a thank-you note.
// Nothing is sent anywhere: the browser checks the required fields first,
// then we put the form's data-thanks text in the paragraph right after it.

var forms = document.querySelectorAll("form[data-thanks]");

forms.forEach(function(form) {
	form.addEventListener("submit", function(event) {
		event.preventDefault();
		var message = form.nextElementSibling;
		message.textContent = form.dataset.thanks;
		message.classList.add("success");
		form.reset();
	});
});
