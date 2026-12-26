// カードを表示した後、各店舗のOGP情報を取得する。
document.querySelectorAll('.maps_card').forEach(async function (card) {
    try {
        const response = await fetch(`ogp.php?url=${encodeURIComponent(card.href)}`);
        if (!response.ok) return;
        const ogp = await response.json();
        if (ogp.title) card.querySelector('strong').textContent = ogp.title;
        if (ogp.description) card.querySelector('.maps_card_text > span').textContent = ogp.description;
        if (ogp.image) {
            const imageUrl = new URL(ogp.image);
            if (imageUrl.protocol !== 'https:') return;
            const image = document.createElement('img');
            image.src = imageUrl.href;
            image.alt = '';
            card.querySelector('.maps_card_image').replaceChildren(image);
        }
    } catch (error) {
        console.error('Google Mapsの画像を取得できませんでした。', error);
    }
});
