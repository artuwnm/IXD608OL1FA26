// HEART ON FAVORITES 
(function () {
	const KEY = 'matchacart-favorites';
	const load = () => { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } };
	const save = (ids) => { try { localStorage.setItem(KEY, JSON.stringify(ids)); } catch (e) {} };

	function paintHearts() {
		const favs = load();
		document.querySelectorAll('.btn-fav').forEach(btn => {
			btn.setAttribute('aria-pressed', favs.includes(btn.dataset.productId) ? 'true' : 'false');
		});
	}

	document.addEventListener('click', (event) => {
		const btn = event.target.closest('.btn-fav');
		if (!btn) return;
		const id = btn.dataset.productId;
		let favs = load();
		const on = !favs.includes(id);
		favs = on ? [...favs, id] : favs.filter(f => f !== id);
		save(favs);
		document.querySelectorAll(`.btn-fav[data-product-id="${id}"]`)
			.forEach(b => b.setAttribute('aria-pressed', on ? 'true' : 'false'));
	});

	document.addEventListener('DOMContentLoaded', paintHearts);
	new MutationObserver(paintHearts).observe(document.documentElement, { childList: true, subtree: true });
})();