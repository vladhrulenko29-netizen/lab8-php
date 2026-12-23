document.addEventListener('DOMContentLoaded',function(){
const form=document.getElementById('surveyForm'),statusBox=document.getElementById('surveyStatus'),submitBtn=document.getElementById('submitBtn');
if(!form)return;
form.addEventListener('submit',function(e){
e.preventDefault();const xhr=new XMLHttpRequest();
submitBtn.disabled=true;statusBox.textContent='Надсилання даних...';statusBox.className='status-box';
xhr.onreadystatechange=function(){
if(xhr.readyState!==4)return;submitBtn.disabled=false;
if(xhr.status===200){try{const d=JSON.parse(xhr.responseText);statusBox.textContent=d.message||(d.ok?'Збережено':'Помилка');statusBox.className='status-box '+(d.ok?'success':'error');if(d.ok)form.reset();}catch(err){statusBox.textContent='Некоректна відповідь сервера.';statusBox.className='status-box error';}}
else{statusBox.textContent='Помилка запиту (HTTP '+xhr.status+').';statusBox.className='status-box error';}
};
xhr.open('POST','submit_survey.php',true);xhr.send(new FormData(form));
});});