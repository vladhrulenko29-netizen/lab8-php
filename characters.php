<?php $pageTitle='Динамічна таблиця (jQuery)';require __DIR__.'/templates/header.php';?>
<h1>Динамічна таблиця персонажів (jQuery)</h1>
<p>Дані завантажуються з <code>http://lab.vntu.org/api-server/lab7.php</code> (із запасним <code>proxy.php</code> при помилці CORS).</p>
<div class="controls">
<button type="button" id="refreshTableBtn">Оновити дані</button>
<button type="button" id="sortNameBtn">Сортувати за name</button>
<button type="button" id="sortAffiliationBtn">Сортувати за affiliation</button>
</div>
<div id="tableStatus" class="status-box" aria-live="polite"></div>
<table class="data-table" id="charactersTable"><thead><tr><th>#</th><th>Name</th><th>Affiliation</th><th>Rank / Info</th></tr></thead><tbody><tr><td colspan="4">Завантаження...</td></tr></tbody></table>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="js/characters.js"></script>
<?php require __DIR__.'/templates/footer.php';?>