(function(){
 const button=document.querySelector('.menu-toggle');
 const menu=document.getElementById('primary-menu');
 if(!button||!menu)return;
 function close(){menu.classList.remove('is-open');button.setAttribute('aria-expanded','false');}
 button.addEventListener('click',function(){const expanded=button.getAttribute('aria-expanded')==='true';button.setAttribute('aria-expanded',String(!expanded));menu.classList.toggle('is-open',!expanded);});
 document.addEventListener('keydown',function(event){if(event.key==='Escape'&&menu.classList.contains('is-open')){close();button.focus();}});
 document.addEventListener('click',function(event){if(!menu.contains(event.target)&&!button.contains(event.target))close();});
 menu.addEventListener('click',function(event){if(event.target.closest('a'))close();});
})();
