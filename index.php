<?php $pageTitle='Анкета опитування (AJAX)';require __DIR__.'/templates/header.php';?>
<h1>Анкета опитування</h1>
<p>Форма надсилається на сервер через <code>XMLHttpRequest</code> (POST) без перезавантаження сторінки.</p>
<form id="surveyForm" class="card-form" action="submit_survey.php" method="post">
<label for="name">Ім’я *</label><input type="text" id="name" name="name" required placeholder="Введіть ім’я">
<label for="email">Email *</label><input type="email" id="email" name="email" required placeholder="example@mail.com">
<label for="q1">Як часто ви користуєтесь веб-сервісами?</label>
<select id="q1" name="q1"><option value="Щодня">Щодня</option><option value="Кілька разів на тиждень">Кілька разів на тиждень</option><option value="Рідко">Рідко</option></select>
<label for="q2">Яка технологія вам подобається найбільше?</label><input type="text" id="q2" name="q2" placeholder="JavaScript, PHP, Python...">
<label for="q3">Коментар або побажання</label><textarea id="q3" name="q3" rows="3" placeholder="Ваш коментар..."></textarea>
<button type="submit" id="submitBtn">Надіслати анкету</button></form>
<div id="surveyStatus" class="status-box" aria-live="polite"></div>
<script src="js/survey.js"></script>
<?php require __DIR__.'/templates/footer.php';?>