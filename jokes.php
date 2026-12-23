<?php $pageTitle='Випадкові жарти (XMLHttpRequest)';require __DIR__.'/templates/header.php';?>
<h1>Випадковий жарт</h1>
<p>Завантаження виконується з файлу <code>jokes.txt</code> за допомогою <code>XMLHttpRequest</code> без перезавантаження сторінки.</p>
<div id="jokeBox" class="joke-box">Натисніть кнопку нижче, щоб отримати жарт.</div>
<button type="button" id="loadJokeBtn">Показати інший жарт</button>
<script src="js/jokes.js"></script>
<?php require __DIR__.'/templates/footer.php';?>