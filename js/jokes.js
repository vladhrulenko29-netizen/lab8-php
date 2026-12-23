function loadRandomJoke(){
const box=document.getElementById('jokeBox'),xhr=new XMLHttpRequest();
xhr.onreadystatechange=function(){
if(xhr.readyState!==4)return;
if(xhr.status===200){
const lines=xhr.responseText.split(/\r?\n/).map(s=>s.trim()).filter(Boolean);
box.textContent=lines.length?lines[Math.floor(Math.random()*lines.length)]:'Файл jokes.txt порожній.';
}else{box.textContent='Не вдалося завантажити жарти (HTTP '+xhr.status+').';}
};
xhr.open('GET','jokes.txt?t='+Date.now(),true);xhr.send();
}
document.addEventListener('DOMContentLoaded',function(){const b=document.getElementById('loadJokeBtn');if(b)b.addEventListener('click',loadRandomJoke);loadRandomJoke();});